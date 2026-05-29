<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Portfolio;

class PortfolioController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'project_url' => 'nullable|url|max:255',
            'portfolio_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ]);

        $filePath = null;

        if ($request->hasFile('portfolio_file')) {
            $filePath = $request->file('portfolio_file')->store('portfolios', 'public');
        }

        Portfolio::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'project_url' => $request->project_url,
            'file_path' => $filePath,
        ]);

        return back()->with('success', 'Portfolio item added successfully.');
    }

    public function destroy($id)
    {
        $portfolio = Portfolio::where('user_id', auth()->id())
            ->findOrFail($id);

        $portfolio->delete();

        return back()->with('success', 'Portfolio item deleted successfully.');
    }
}