@include('layouts.dashboard-start', ['title' => 'Browse Work Requests'])

<div class="space-y-6">

    <h2 class="text-2xl font-bold">Available Client Work Requests</h2>

    @forelse($requests as $request)
        <div class="bg-slate-900 border border-white/10 rounded-2xl p-6 shadow-xl">
            <div class="flex justify-between items-start gap-4">

                <div>
                    <h3 class="text-xl font-bold">{{ $request->title }}</h3>

                    <p class="text-slate-400 mt-2">
                        {{ $request->description }}
                    </p>

                    <div class="mt-4 flex flex-wrap gap-3 text-sm">
                        <span class="bg-slate-800 px-3 py-1 rounded-lg">
                            Budget: ₹{{ $request->budget }}
                        </span>

                        <span class="bg-green-700 px-3 py-1 rounded-lg">
                            {{ ucfirst($request->status) }}
                        </span>

                        @if($request->deadline)
                            <span class="bg-slate-800 px-3 py-1 rounded-lg">
                                Deadline: {{ $request->deadline }}
                            </span>
                        @endif
                    </div>
                </div>

                <a href="/freelancer/requests/{{ $request->id }}"
                   class="bg-indigo-600 hover:bg-indigo-700 px-5 py-3 rounded-xl">
                    View & Apply
                </a>

            </div>
        </div>
    @empty
        <div class="bg-slate-900 border border-white/10 rounded-2xl p-6 text-slate-400">
            No open work requests available right now.
        </div>
    @endforelse

</div>

@include('layouts.dashboard-end')