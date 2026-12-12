<?php

namespace App\Http\Controllers\Invest;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Project;

class InvestProjectController extends Controller
{
    public function index()
    {
        $categories     = Category::where('active', true)->get();
        $tab            = request('tab', 'active');
        $search         = request('search', '');
        $categoryFilter = request('category', '');

        $query = Project::with('category')->where('status', $tab);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title_mk', 'like', "%{$search}%")
                  ->orWhere('title_en', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($categoryFilter) {
            $query->where('category_id', $categoryFilter);
        }

        $projects = $query->get();

        return view('invest.projects', compact('projects', 'categories', 'tab', 'search', 'categoryFilter'));
    }

    public function show(Project $project)
    {
        $updates = $project->projectUpdates()->orderBy('date', 'desc')->get();

        return view('invest.project_show', compact('project', 'updates'));
    }
}
