<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\Notification;

class ProjectMilestoneController extends Controller
{
    public function index($projectId)
    {
        $project = Project::findOrFail($projectId);

        $this->authorizeProjectAccess($project);

        $milestones = ProjectMilestone::where('project_id', $project->id)
            ->latest()
            ->get();

        return view('milestones.index', compact('project', 'milestones'));
    }

    public function store(Request $request, $projectId)
    {
        $project = Project::findOrFail($projectId);

        if (auth()->user()->role !== 'client') {
            abort(403);
        }

        if ((int) $project->client_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'amount' => 'required|numeric|min:1|max:500000',
            'deadline' => 'nullable|date|after_or_equal:today',
        ]);

        $milestone = ProjectMilestone::create([
            'project_id' => $project->id,
            'title' => $request->title,
            'description' => $request->description,
            'amount' => $request->amount,
            'deadline' => $request->deadline,
            'status' => 'pending',
            'is_paid' => false,
        ]);

        Notification::create([
            'user_id' => $project->user_id,
            'title' => 'New Milestone Created',
            'message' => 'A new milestone was created for project: ' . $project->title,
            'type' => 'milestone_created',
            'url' => '/projects/' . $project->id . '/milestones',
        ]);

        return back()->with('success', 'Milestone created successfully.');
    }

    public function start($id)
    {
        $milestone = ProjectMilestone::findOrFail($id);
        $project = Project::findOrFail($milestone->project_id);

        if (auth()->user()->role !== 'freelancer') {
            abort(403);
        }

        if ((int) $project->user_id !== auth()->id()) {
            abort(403);
        }

        $milestone->update([
            'status' => 'in_progress',
        ]);

        return back()->with('success', 'Milestone started.');
    }

    public function submit($id)
    {
        $milestone = ProjectMilestone::findOrFail($id);
        $project = Project::findOrFail($milestone->project_id);

        if (auth()->user()->role !== 'freelancer') {
            abort(403);
        }

        if ((int) $project->user_id !== auth()->id()) {
            abort(403);
        }

        $milestone->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        Notification::create([
            'user_id' => $project->client_id,
            'title' => 'Milestone Submitted',
            'message' => 'A milestone was submitted for approval: ' . $milestone->title,
            'type' => 'milestone_submitted',
            'url' => '/projects/' . $project->id . '/milestones',
        ]);

        return back()->with('success', 'Milestone submitted for client approval.');
    }

    public function approve($id)
    {
        $milestone = ProjectMilestone::findOrFail($id);
        $project = Project::findOrFail($milestone->project_id);

        if (auth()->user()->role !== 'client') {
            abort(403);
        }

        if ((int) $project->client_id !== auth()->id()) {
            abort(403);
        }

        $milestone->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        Notification::create([
            'user_id' => $project->user_id,
            'title' => 'Milestone Approved',
            'message' => 'Your milestone was approved: ' . $milestone->title,
            'type' => 'milestone_approved',
            'url' => '/projects/' . $project->id . '/milestones',
        ]);

        return back()->with('success', 'Milestone approved.');
    }

    public function markPaid($id)
    {
        $milestone = ProjectMilestone::findOrFail($id);
        $project = Project::findOrFail($milestone->project_id);

        if (auth()->user()->role !== 'client') {
            abort(403);
        }

        if ((int) $project->client_id !== auth()->id()) {
            abort(403);
        }

        $milestone->update([
            'status' => 'paid',
            'is_paid' => true,
            'paid_at' => now(),
        ]);

        Notification::create([
            'user_id' => $project->user_id,
            'title' => 'Milestone Payment Released',
            'message' => 'Payment was released for milestone: ' . $milestone->title,
            'type' => 'milestone_paid',
            'url' => '/projects/' . $project->id . '/milestones',
        ]);

        return back()->with('success', 'Milestone marked as paid.');
    }

    private function authorizeProjectAccess(Project $project): void
    {
        if (auth()->user()->role === 'client' && (int) $project->client_id === auth()->id()) {
            return;
        }

        if (auth()->user()->role === 'freelancer' && (int) $project->user_id === auth()->id()) {
            return;
        }

        abort(403);
    }
}