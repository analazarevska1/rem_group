<?php

namespace App\Http\Controllers\Invest;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class InvestAnalyticsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $plan = $user->investmentPlans()
            ->with('planAllocations.category')
            ->whereIn('status', ['confirmed', 'reviewed'])
            ->latest()->first();

        $categories = Category::where('active', true)->with('categoryPerformance')->get();

        $perfByCategory = [];
        foreach ($categories as $cat) {
            $perfByCategory[$cat->id] = $cat->categoryPerformance->sortBy('year');
        }

        $weightedReturn    = null;
        $weightedBreakdown = [];

        if ($plan) {
            $totalW = 0;
            foreach ($plan->planAllocations as $alloc) {
                $latestPerf = isset($perfByCategory[$alloc->category_id])
                    ? $perfByCategory[$alloc->category_id]->last()
                    : null;
                if ($latestPerf) {
                    $contribution = ($alloc->percent / 100) * $latestPerf->return_percent;
                    $totalW      += $contribution;
                    $weightedBreakdown[] = [
                        'category'     => $alloc->category,
                        'percent'      => $alloc->percent,
                        'return'       => $latestPerf->return_percent,
                        'type'         => $latestPerf->figure_type,
                        'contribution' => $contribution,
                    ];
                }
            }
            $weightedReturn = $totalW;
        }

        return view('invest.analytics', compact('user', 'plan', 'categories', 'perfByCategory', 'weightedReturn', 'weightedBreakdown'));
    }
}
