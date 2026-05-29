<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIController extends Controller
{
    public function enhance(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:5000',
        ]);

        $response = Http::timeout(120)
            ->post('http://127.0.0.1:5050/enhance', [
                'prompt' => $request->prompt,
            ]);

        return response()->json(
            $response->json()
        );
    }

    public function proposal(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:5000',
        ]);

        $response = Http::timeout(120)
            ->post('http://127.0.0.1:5050/proposal', [
                'prompt' => $request->prompt,
            ]);

        return response()->json(
            $response->json()
        );
    }
}