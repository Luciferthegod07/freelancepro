<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    // Show all clients
    public function index()
    {
        $clients = Client::where('user_id', auth()->id())->latest()->get();

        return view('freelancer.clients.index', compact('clients'));
    }

    // Show create form
    public function create()
    {
        return view('freelancer.clients.create');
    }

    // Store client
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'nullable|email',
            'phone' => 'nullable',
            'company' => 'nullable',
            'notes' => 'nullable',
        ]);

        Client::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'company' => $request->company,
            'notes' => $request->notes,
        ]);

        return redirect('/freelancer/clients')
            ->with('success', 'Client added successfully');
    }

    // Edit form
    public function edit($id)
    {
        $client = Client::findOrFail($id);

        return view('freelancer.clients.edit', compact('client'));
    }

    // Update client
    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $client->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'company' => $request->company,
            'notes' => $request->notes,
        ]);

        return redirect('/freelancer/clients')
            ->with('success', 'Client updated successfully');
    }

    // Delete client
    public function destroy($id)
    {
        $client = Client::findOrFail($id);

        $client->delete();

        return back()->with('success', 'Client deleted');
    }
}