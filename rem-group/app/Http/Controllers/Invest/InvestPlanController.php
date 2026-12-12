<?php

namespace App\Http\Controllers\Invest;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\InvestmentPlan;
use App\Models\PlanAllocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvestPlanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $categories = Category::where('active', true)->get();
        $plan = $user->investmentPlans()->with('planAllocations')->latest()->first();

        // Build allocation map keyed by category_id
        $allocations = [];
        if ($plan) {
            foreach ($plan->planAllocations as $alloc) {
                $allocations[$alloc->category_id] = $alloc->percent;
            }
        }

        return view('invest.investments', compact('user', 'categories', 'plan', 'allocations'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'total_capital' => ['required', 'numeric', 'min:1'],
            'allocations'   => ['required', 'array'],
            'allocations.*' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $categories = Category::where('active', true)->pluck('id')->all();

        // Validate that submitted keys match active categories
        foreach ($request->allocations as $catId => $pct) {
            if (! in_array((int) $catId, $categories)) {
                return back()->withErrors(['allocations' => 'Invalid category.'])->withInput();
            }
        }

        // Integer-safe sum check: convert to cents (×100) and sum
        $sumCents = 0;
        foreach ($request->allocations as $pct) {
            $sumCents += (int) round((float) $pct * 100);
        }

        $plan = $user->investmentPlans()->where('status', 'draft')->latest()->first();

        DB::transaction(function () use ($user, $request, $plan) {
            if (! $plan) {
                $newPlan = InvestmentPlan::create([
                    'user_id'       => $user->id,
                    'total_capital' => $request->total_capital,
                    'status'        => 'draft',
                ]);
            } else {
                $plan->update(['total_capital' => $request->total_capital]);
                $newPlan = $plan;
            }

            $newPlan->planAllocations()->delete();

            foreach ($request->allocations as $catId => $pct) {
                PlanAllocation::create([
                    'investment_plan_id' => $newPlan->id,
                    'category_id'        => (int) $catId,
                    'percent'            => round((float) $pct, 2),
                ]);
            }
        });

        return back()->with('success', __('invest.plan.draft_saved'));
    }

    public function confirm(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'total_capital' => ['required', 'numeric', 'min:1'],
            'allocations'   => ['required', 'array'],
            'allocations.*' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        // Server-side 100% check
        $sumCents = 0;
        foreach ($request->allocations as $pct) {
            $sumCents += (int) round((float) $pct * 100);
        }

        if ($sumCents !== 10000) {
            return back()->withErrors(['allocations' => __('invest.plan.must_be_100')])->withInput();
        }

        $categories = Category::where('active', true)->pluck('id')->all();
        foreach ($request->allocations as $catId => $pct) {
            if (! in_array((int) $catId, $categories)) {
                return back()->withErrors(['allocations' => 'Invalid category.'])->withInput();
            }
        }

        DB::transaction(function () use ($user, $request) {
            // Cancel any existing draft
            $user->investmentPlans()->where('status', 'draft')->delete();

            $plan = InvestmentPlan::create([
                'user_id'       => $user->id,
                'total_capital' => $request->total_capital,
                'status'        => 'confirmed',
                'confirmed_at'  => now(),
            ]);

            foreach ($request->allocations as $catId => $pct) {
                PlanAllocation::create([
                    'investment_plan_id' => $plan->id,
                    'category_id'        => (int) $catId,
                    'percent'            => round((float) $pct, 2),
                ]);
            }
        });

        return redirect()->route('invest.investments.confirmed', ['locale' => app()->getLocale()]);
    }

    public function confirmed()
    {
        $user = Auth::user();
        $plan = $user->investmentPlans()->where('status', 'confirmed')->orWhere('status', 'reviewed')->latest()->first();

        return view('invest.investments_confirmed', compact('user', 'plan'));
    }
}
