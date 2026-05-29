@include('layouts.dashboard-start', ['title' => 'My Work Requests'])

<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold">My Work Requests</h2>

        <a href="/client/requests/create"
           class="bg-indigo-600 hover:bg-indigo-700 px-5 py-3 rounded-xl">
            Post New Request
        </a>
    </div>

    @forelse($requests as $request)
        <div class="bg-slate-900 border border-white/10 rounded-2xl p-6">
            <div class="flex justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold">{{ $request->title }}</h3>
                    <p class="text-slate-400 mt-2">{{ $request->description }}</p>
                    <p class="mt-3">Budget: ₹{{ $request->budget }}</p>
                    <p class="text-sm text-slate-400">Status: {{ ucfirst($request->status) }}</p>
                </div>

                <a href="/client/requests/{{ $request->id }}"
                   class="text-indigo-400 hover:underline">
                    View Applications
                </a>
            </div>
        </div>
    @empty
        <div class="bg-slate-900 border border-white/10 rounded-2xl p-6 text-slate-400">
            No work requests posted yet.
        </div>
    @endforelse
</div>

@include('layouts.dashboard-end')