<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        $activities = ActivityLog::where(function ($query) {
                $query->where('user_id', auth()->id())
                    ->orWhereNull('user_id');
            })
            ->latest()
            ->paginate(20);

        return view('activity.index', compact('activities'));
    }

    public function adminIndex()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $activities = ActivityLog::latest()
            ->paginate(30);

        return view('admin.activity.index', compact('activities'));
    }
}