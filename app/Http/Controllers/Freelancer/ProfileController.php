<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('freelancer.profile.edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'status' => 'required|in:active,offline,busy',
            'freelancer_category' => 'nullable|string|max:255',
            'skills' => 'nullable|string|max:1000',
            'bio' => 'nullable|string|max:3000',

            'experience' => 'nullable|string|max:255',
            'availability' => 'nullable|string|max:255',

            'service_title' => 'nullable|string|max:255',
            'service_description' => 'nullable|string|max:3000',

            'starting_price' => 'nullable|numeric|min:0|max:500000',
            'hourly_rate' => 'nullable|numeric|min:0|max:500000',

            'instagram_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'portfolio_url' => 'nullable|url|max:255',
        ]);

        $user = auth()->user();

        $profileImagePath = $user->profile_image;

        if ($request->hasFile('profile_image')) {

            if ($profileImagePath && Storage::disk('public')->exists($profileImagePath)) {
                Storage::disk('public')->delete($profileImagePath);
            }

            $profileImagePath = $request->file('profile_image')
                ->store('profile-images', 'public');
        }

        $user->update([
            'profile_image' => $profileImagePath,

            'status' => $request->status,
            'freelancer_category' => $request->freelancer_category,
            'skills' => $request->skills,
            'bio' => $request->bio,

            'experience' => $request->experience,
            'availability' => $request->availability,

            'service_title' => $request->service_title,
            'service_description' => $request->service_description,

            'starting_price' => $request->starting_price,
            'hourly_rate' => $request->hourly_rate,

            'instagram_url' => $request->instagram_url,
            'linkedin_url' => $request->linkedin_url,
            'github_url' => $request->github_url,
            'portfolio_url' => $request->portfolio_url,
        ]);

        return back()->with('success', 'Freelancer profile updated successfully.');
    }
}