<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\User;
use App\Models\ActivityLog;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('freelancer.projects.index', compact('projects'));
    }

    public function create()
    {
        $clients = Client::latest()->get();

        return view('freelancer.projects.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|in:pending,ongoing,completed',
            'budget' => 'nullable|numeric|min:1|max:500000',
            'deadline' => 'nullable|date|after_or_equal:today',
        ]);

        $project = Project::create([
            'user_id' => auth()->id(),
            'client_id' => $request->client_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'budget' => $request->budget,
            'deadline' => $request->deadline,
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Project Created',
            'description' => auth()->user()->name . ' created project: ' . $project->title,
            'type' => 'project',
            'icon' => '📁',
            'color' => 'bg-indigo-600',
            'url' => '/freelancer/projects',
        ]);

        if ($project->status === 'completed') {
            $this->createInvoiceForCompletedProject($project);
        }

        return redirect('/freelancer/projects')
            ->with('success', 'Project created successfully');
    }

    public function edit($id)
    {
        $project = Project::where('user_id', auth()->id())
            ->findOrFail($id);

        $clients = Client::latest()->get();

        return view('freelancer.projects.edit', compact('project', 'clients'));
    }

    public function update(Request $request, $id)
    {
        $project = Project::where('user_id', auth()->id())
            ->findOrFail($id);

        $deadlineRule = $project->deadline && $request->deadline === $project->deadline
            ? 'nullable|date'
            : 'nullable|date|after_or_equal:today';

        $request->validate([
            'client_id' => 'required',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|in:pending,ongoing,completed',
            'budget' => 'nullable|numeric|min:1|max:500000',
            'deadline' => $deadlineRule,
        ]);

        $oldStatus = $project->status;

        $project->update([
            'client_id' => $request->client_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'budget' => $request->budget,
            'deadline' => $request->deadline,
        ]);

        $project->refresh();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Project Updated',
            'description' => auth()->user()->name . ' updated project: ' . $project->title,
            'type' => 'project',
            'icon' => '✏️',
            'color' => 'bg-purple-600',
            'url' => '/freelancer/projects',
        ]);

        if ($oldStatus !== $project->status) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'Project Status Changed',
                'description' => 'Project "' . $project->title . '" changed from ' . ucfirst($oldStatus) . ' to ' . ucfirst($project->status) . '.',
                'type' => 'project',
                'icon' => '🔄',
                'color' => $project->status === 'completed' ? 'bg-green-600' : 'bg-indigo-600',
                'url' => '/freelancer/projects',
            ]);
        }

        if ($oldStatus !== 'completed' && $project->status === 'completed') {
            $this->createInvoiceForCompletedProject($project);
        }

        return redirect('/freelancer/projects')
            ->with('success', 'Project updated successfully');
    }

    public function destroy($id)
    {
        $project = Project::where('user_id', auth()->id())
            ->findOrFail($id);

        $projectTitle = $project->title;

        $project->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Project Deleted',
            'description' => auth()->user()->name . ' deleted project: ' . $projectTitle,
            'type' => 'project',
            'icon' => '🗑️',
            'color' => 'bg-red-600',
            'url' => '/freelancer/projects',
        ]);

        return back()->with('success', 'Project deleted');
    }

    private function createInvoiceForCompletedProject(Project $project): void
    {
        $alreadyExists = Invoice::where('project_id', $project->id)->exists();

        if ($alreadyExists) {
            return;
        }

        $clientRecord = Client::find($project->client_id);

        if (!$clientRecord) {
            return;
        }

        $clientUser = User::where('email', $clientRecord->email)->first();

        $invoice = Invoice::create([
            'user_id' => $project->user_id,
            'client_id' => $project->client_id,
            'project_id' => $project->id,
            'invoice_number' => 'INV-' . now()->format('YmdHis') . '-' . $project->id,
            'amount' => $project->budget ?? 0,
            'status' => 'pending',
            'due_date' => now()->addDays(7),
            'notes' => 'Auto-generated invoice for completed project: ' . $project->title,
        ]);

        ActivityLog::create([
            'user_id' => $project->user_id,
            'action' => 'Invoice Generated',
            'description' => 'Invoice ' . $invoice->invoice_number . ' was generated for completed project: ' . $project->title,
            'type' => 'invoice',
            'icon' => '🧾',
            'color' => 'bg-green-600',
            'url' => '/freelancer/invoices',
        ]);

        if ($clientUser) {
            ActivityLog::create([
                'user_id' => $clientUser->id,
                'action' => 'New Invoice Received',
                'description' => 'A new invoice was generated for project: ' . $project->title,
                'type' => 'invoice',
                'icon' => '🧾',
                'color' => 'bg-yellow-600',
                'url' => '/client/invoices',
            ]);

            Notification::create([
                'user_id' => $clientUser->id,
                'title' => 'New Invoice Generated',
                'message' => 'An invoice was generated for completed project: ' . $project->title,
                'type' => 'invoice_generated',
                'url' => '/client/invoices',
            ]);
        }

        Notification::create([
            'user_id' => $project->user_id,
            'title' => 'Invoice Created',
            'message' => 'Invoice #' . $invoice->invoice_number . ' was created for project: ' . $project->title,
            'type' => 'invoice_created',
            'url' => '/freelancer/invoices',
        ]);
    }
}