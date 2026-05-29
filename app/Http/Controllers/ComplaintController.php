<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\User;
use App\Models\Notification;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = Complaint::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('complaints.index', compact('complaints'));
    }

    public function create()
    {
        $users = User::where('id', '!=', auth()->id())
            ->whereIn('role', ['client', 'freelancer'])
            ->orderBy('name')
            ->get();

        return view('complaints.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'against_user_id' => 'nullable|exists:users,id',
            'category' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:5000',
        ]);

        $complaint = Complaint::create([
            'user_id' => auth()->id(),
            'against_user_id' => $request->against_user_id,
            'category' => $request->category,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'open',
        ]);

        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => 'New Complaint Submitted',
                'message' => auth()->user()->name . ' submitted a complaint: ' . $complaint->subject,
                'type' => 'complaint',
                'url' => '/admin/complaints',
            ]);
        }

        return redirect('/complaints')
            ->with('success', 'Complaint submitted successfully. Admin will review it privately.');
    }

    public function adminIndex()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $complaints = Complaint::latest()->get();

        return view('admin.complaints.index', compact('complaints'));
    }

    public function adminShow($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $complaint = Complaint::findOrFail($id);

        return view('admin.complaints.show', compact('complaint'));
    }

    public function adminUpdate(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:open,reviewing,resolved,closed',
            'admin_reply' => 'nullable|string|max:5000',
        ]);

        $complaint = Complaint::findOrFail($id);

        $complaint->update([
            'status' => $request->status,
            'admin_reply' => $request->admin_reply,
        ]);

        Notification::create([
            'user_id' => $complaint->user_id,
            'title' => 'Complaint Updated',
            'message' => 'Your complaint "' . $complaint->subject . '" was updated by admin.',
            'type' => 'complaint_update',
            'url' => '/complaints',
        ]);

        return back()->with('success', 'Complaint updated successfully.');
    }
}