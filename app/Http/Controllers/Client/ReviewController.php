<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Project;
use App\Models\User;
use App\Models\Notification;

class ReviewController extends Controller
{
    public function store(Request $request, $projectId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $project = Project::findOrFail($projectId);

        if ((int) $project->client_id !== auth()->id()) {
            return back()->with('error', 'You can review only your own project.');
        }

        if ($project->status !== 'completed') {
            return back()->with('error', 'You can only review completed projects.');
        }

        $existingReview = Review::where('project_id', $project->id)
            ->where('client_user_id', auth()->id())
            ->first();

        if ($existingReview) {
            return back()->with('error', 'You already reviewed this project.');
        }

        $review = Review::create([
            'client_user_id' => auth()->id(),
            'freelancer_user_id' => $project->user_id,
            'project_id' => $project->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        $freelancer = User::findOrFail($project->user_id);

        $reviews = Review::where('freelancer_user_id', $freelancer->id)->get();

        $freelancer->update([
            'average_rating' => round($reviews->avg('rating'), 2),
            'total_reviews' => $reviews->count(),
        ]);

        Notification::create([
            'user_id' => $freelancer->id,
            'title' => 'New Review Received',
            'message' => auth()->user()->name . ' gave you a ' . $review->rating . '-star review for: ' . $project->title,
            'type' => 'review',
            'url' => '/freelancer/profile',
        ]);

        return back()->with('success', 'Review submitted successfully.');
    }
}