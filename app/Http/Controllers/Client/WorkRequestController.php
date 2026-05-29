<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WorkRequest;
use App\Models\WorkRequestApplication;
use App\Models\Project;
use App\Models\Notification;
use App\Models\Conversation;
use App\Models\Client;

class WorkRequestController extends Controller
{
    public function index()
    {
        $requests = WorkRequest::where('client_user_id', auth()->id())
            ->latest()
            ->get();

        return view('client.requests.index', compact('requests'));
    }

    public function create()
    {
        return view('client.requests.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'budget' => 'required|numeric|min:1|max:500000',
            'deadline' => 'nullable|date|after_or_equal:today',
        ]);

        WorkRequest::create([
            'client_user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'budget' => $request->budget,
            'deadline' => $request->deadline,
            'status' => 'open',
        ]);

        return redirect('/client/requests')
            ->with('success', 'Work request posted successfully.');
    }

    public function show($id)
    {
        $workRequest = WorkRequest::where('client_user_id', auth()->id())
            ->findOrFail($id);

        $applications = WorkRequestApplication::where('work_request_id', $workRequest->id)
            ->latest()
            ->get();

        return view('client.requests.show', compact('workRequest', 'applications'));
    }

    public function approve($id)
    {
        $application = WorkRequestApplication::findOrFail($id);

        $workRequest = WorkRequest::where('client_user_id', auth()->id())
            ->findOrFail($application->work_request_id);

        if ($application->status === 'approved') {
            return back()->with('success', 'This freelancer is already approved.');
        }

        $client = Client::firstOrCreate(
            [
                'email' => auth()->user()->email,
            ],
            [
                'user_id' => auth()->id(),
                'name' => auth()->user()->name,
                'phone' => null,
                'company' => null,
            ]
        );

        $application->update([
            'status' => 'approved',
        ]);

        $declinedApplications = WorkRequestApplication::where('work_request_id', $workRequest->id)
            ->where('id', '!=', $application->id)
            ->get();

        foreach ($declinedApplications as $declinedApplication) {
            $declinedApplication->update([
                'status' => 'declined',
            ]);

            Notification::create([
                'user_id' => $declinedApplication->freelancer_user_id,
                'title' => 'Proposal Declined',
                'message' => 'Your proposal was declined for: ' . $workRequest->title,
                'type' => 'proposal_declined',
                'url' => '/freelancer/requests/' . $workRequest->id,
            ]);
        }

        $workRequest->update([
            'status' => 'assigned',
            'selected_freelancer_id' => $application->freelancer_user_id,
        ]);

        $project = Project::create([
            'user_id' => $application->freelancer_user_id,
            'client_id' => $client->id,
            'title' => $workRequest->title,
            'description' => $workRequest->description,
            'budget' => $application->proposed_budget ?? $workRequest->budget,
            'deadline' => $workRequest->deadline,
            'status' => 'ongoing',
        ]);

        $conversation = Conversation::firstOrCreate([
            'client_user_id' => auth()->id(),
            'freelancer_user_id' => $application->freelancer_user_id,
        ]);

        Notification::create([
            'user_id' => $application->freelancer_user_id,
            'title' => 'Proposal Approved',
            'message' => 'Your proposal was approved for: ' . $workRequest->title . '. You can now chat with the client.',
            'type' => 'proposal_approved',
            'url' => '/chat/' . $conversation->id,
        ]);

        Notification::create([
            'user_id' => auth()->id(),
            'title' => 'Freelancer Hired',
            'message' => 'You approved a freelancer for: ' . $workRequest->title . '. Chat is now unlocked.',
            'type' => 'freelancer_hired',
            'url' => '/chat/' . $conversation->id,
        ]);

        return back()->with('success', 'Freelancer approved, project created, and chat unlocked.');
    }

    public function decline($id)
    {
        $application = WorkRequestApplication::findOrFail($id);

        $workRequest = WorkRequest::where('client_user_id', auth()->id())
            ->findOrFail($application->work_request_id);

        $application->update([
            'status' => 'declined',
        ]);

        Notification::create([
            'user_id' => $application->freelancer_user_id,
            'title' => 'Proposal Declined',
            'message' => 'Your proposal was declined for: ' . $workRequest->title,
            'type' => 'proposal_declined',
            'url' => '/freelancer/requests/' . $workRequest->id,
        ]);

        Notification::create([
            'user_id' => auth()->id(),
            'title' => 'Proposal Declined',
            'message' => 'You declined a proposal for: ' . $workRequest->title,
            'type' => 'proposal_declined_client',
            'url' => '/client/requests/' . $workRequest->id,
        ]);

        return back()->with('success', 'Application declined and both sides notified.');
    }
}