<?php

namespace App\Http\Controllers\Invest;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\InvestmentPlan;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class InvestAdminController extends Controller
{
    public function index()
    {
        $userCount        = User::where('role', 'investor')->count();
        $pendingPlans     = InvestmentPlan::where('status', 'confirmed')->count();
        $projectCount     = Project::count();
        $newInquiries     = Inquiry::where('status', 'new')->count();
        $recentAuditLogs  = AuditLog::with('user')->latest()->limit(10)->get();

        return view('invest.admin.home', compact('userCount', 'pendingPlans', 'projectCount', 'newInquiries', 'recentAuditLogs'));
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->get();

        return view('invest.admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8'],
            'role'     => ['required', 'in:investor,admin'],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        AuditLog::record('create_user', 'User', $user->id, ['name' => $user->name, 'email' => $user->email, 'role' => $user->role]);

        return back()->with('success', __('invest.admin.user_created'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'action' => ['required', 'in:change_role,reset_password,toggle_visible'],
        ]);

        $before = ['role' => $user->role, 'is_visible' => $user->is_visible];

        if ($request->action === 'change_role') {
            $request->validate(['role' => ['required', 'in:investor,admin']]);
            $user->update(['role' => $request->role]);
            AuditLog::record('change_role', 'User', $user->id, ['before' => $before, 'after' => ['role' => $request->role]]);
            return back()->with('success', __('invest.admin.user_updated'));
        }

        if ($request->action === 'reset_password') {
            $newPass = Str::random(12);
            $user->update(['password' => Hash::make($newPass)]);
            AuditLog::record('reset_password', 'User', $user->id, ['note' => 'password reset by admin']);
            return back()->with('success', __('invest.admin.password_reset') . ' ' . $newPass);
        }

        if ($request->action === 'toggle_visible') {
            $user->update(['is_visible' => ! $user->is_visible]);
            AuditLog::record('toggle_visible', 'User', $user->id, ['before' => $before, 'after' => ['is_visible' => $user->is_visible]]);
            return back()->with('success', __('invest.admin.user_updated'));
        }

        return back();
    }

    public function plans()
    {
        $status = request('status', '');
        $query  = InvestmentPlan::with('user')->latest();
        if ($status) {
            $query->where('status', $status);
        }
        $plans = $query->get();

        return view('invest.admin.plans', compact('plans', 'status'));
    }

    public function showPlan(InvestmentPlan $plan)
    {
        $plan->load('user', 'planAllocations.category');

        return view('invest.admin.plan_show', compact('plan'));
    }

    public function reviewPlan(Request $request, InvestmentPlan $plan)
    {
        $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $before = ['status' => $plan->status];

        $plan->update([
            'status'     => 'reviewed',
            'admin_note' => $request->admin_note,
        ]);

        AuditLog::record('review_plan', 'InvestmentPlan', $plan->id, [
            'before'     => $before,
            'after'      => ['status' => 'reviewed'],
            'admin_note' => $request->admin_note,
        ]);

        return redirect()->route('invest.admin.plans', ['locale' => app()->getLocale()])
            ->with('success', __('invest.admin.plan_reviewed'));
    }

    public function projects()
    {
        $categories = Category::where('active', true)->get();
        $projects   = Project::with('category')->orderBy('status')->orderBy('title_mk')->get();

        return view('invest.admin.projects', compact('projects', 'categories'));
    }

    public function storeProject(Request $request)
    {
        $request->validate([
            'category_id'           => ['required', 'exists:categories,id'],
            'title_mk'              => ['required', 'string', 'max:255'],
            'title_en'              => ['required', 'string', 'max:255'],
            'location'              => ['required', 'string', 'max:255'],
            'status'                => ['required', 'in:active,completed'],
            'invested_amount'       => ['required', 'numeric', 'min:0'],
            'target_value'          => ['required', 'numeric', 'min:0'],
            'target_return_percent' => ['required', 'numeric'],
            'progress_percent'      => ['required', 'numeric', 'min:0', 'max:100'],
            'description_mk'        => ['required', 'string'],
            'description_en'        => ['required', 'string'],
        ]);

        $project = Project::create($request->only([
            'category_id', 'title_mk', 'title_en', 'location', 'status',
            'invested_amount', 'target_value', 'target_return_percent',
            'progress_percent', 'description_mk', 'description_en',
        ]));

        AuditLog::record('create_project', 'Project', $project->id, ['title_mk' => $project->title_mk]);

        return back()->with('success', __('invest.admin.project_created'));
    }

    public function updateProject(Request $request, Project $project)
    {
        $request->validate([
            'status'                => ['required', 'in:active,completed'],
            'invested_amount'       => ['required', 'numeric', 'min:0'],
            'target_value'          => ['required', 'numeric', 'min:0'],
            'target_return_percent' => ['required', 'numeric'],
            'progress_percent'      => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $before = $project->only(['status', 'invested_amount', 'target_value', 'target_return_percent', 'progress_percent']);

        $project->update($request->only([
            'status', 'invested_amount', 'target_value', 'target_return_percent', 'progress_percent',
        ]));

        AuditLog::record('update_project', 'Project', $project->id, ['before' => $before, 'after' => $request->only([
            'status', 'invested_amount', 'target_value', 'target_return_percent', 'progress_percent',
        ])]);

        return back()->with('success', __('invest.admin.project_updated'));
    }

    public function auditLog()
    {
        $logs = AuditLog::with('user')->latest()->paginate(50);

        return view('invest.admin.audit', compact('logs'));
    }
}
