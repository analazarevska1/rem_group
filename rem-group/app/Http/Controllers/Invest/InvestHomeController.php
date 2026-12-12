<?php

namespace App\Http\Controllers\Invest;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectUpdate;
use Illuminate\Support\Facades\Auth;

class InvestHomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $plan = $user->investmentPlans()
            ->with(['planAllocations.category'])
            ->whereIn('status', ['confirmed', 'reviewed'])
            ->latest()->first();

        $draftPlan = $user->investmentPlans()->where('status', 'draft')->latest()->first();

        $activeProjects    = Project::where('status', 'active')->count();
        $completedProjects = Project::where('status', 'completed')->count();

        $recentUpdates = ProjectUpdate::with('project')
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();

        return view('invest.home', compact('user', 'plan', 'draftPlan', 'activeProjects', 'completedProjects', 'recentUpdates'));
    }
}
