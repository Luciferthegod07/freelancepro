<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WorkRequest;
use App\Models\WorkRequestApplication;
use App\Models\Notification;

class WorkRequestController extends Controller
{
    public function index()
    {
        $requests = WorkRequest::where('status', 'open')
            ->latest()
            ->get();

        return view('freelancer.requests.index', compact('requests'));
    }

    public function show($id)
    {
        $requestItem = WorkRequest::findOrFail($id);

        return view('freelancer.requests.show', compact('requestItem'));
    }

    public function apply(Request $request, $id)
    {
        $request->validate([
            'message' => 'nullable|string|max:1000',
            'proposed_budget' => 'required|numeric|min:1|max:500000',
        ]);

        $workRequest = WorkRequest::findOrFail($id);

        $alreadyApplied = WorkRequestApplication::where('work_request_id', $id)
            ->where('freelancer_user_id', auth()->id())
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'You already applied to this request.');
        }

        WorkRequestApplication::create([
            'work_request_id' => $id,
            'freelancer_user_id' => auth()->id(),
            'message' => $request->message,
            'proposed_budget' => $request->proposed_budget,
            'status' => 'pending',
        ]);

        Notification::create([
            'user_id' => $workRequest->client_user_id,
            'title' => 'New Proposal Received',
            'message' => auth()->user()->name . ' applied to your work request: ' . $workRequest->title,
            'type' => 'proposal',
            'url' => '/client/requests/' . $workRequest->id,
        ]);

        return back()->with('success', 'Application submitted successfully.');
    }
}