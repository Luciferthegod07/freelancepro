@include('layouts.dashboard-start', ['title' => 'Hired Clients'])

<div class="max-w-7xl mx-auto space-y-8">

    <div>
        <h1 class="text-4xl font-bold">
            My Hired Clients
        </h1>

        <p class="text-slate-400 mt-2">
            Clients who accepted your proposal. Continue chat, milestones, and project work here.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        @forelse($projects as $project)

            @php
                $clientRecord = \App\Models\Client::find($project->client_id);

                $clientUser = $clientRecord
                    ? \App\Models\User::where('email', $clientRecord->email)->first()
                    : null;

                $conversation = null;

                if ($clientUser) {
                    $conversation = \App\Models\Conversation::firstOrCreate([
                        'client_user_id' => $clientUser->id,
                        'freelancer_user_id' => auth()->id(),
                    ]);
                }
            @endphp

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <div class="flex items-start justify-between gap-4">

                    <div>
                        <h2 class="text-2xl font-bold">
                            {{ $clientUser->name ?? $clientRecord->name ?? 'Client' }}
                        </h2>

                        <p class="text-indigo-400 mt-2 font-semibold">
                            {{ $project->title }}
                        </p>

                        <p class="text-slate-400 mt-3 leading-7">
                            {{ \Illuminate\Support\Str::limit($project->description, 160) }}
                        </p>
                    </div>

                    <span class="px-4 py-2 rounded-full text-sm font-semibold
                        {{ $project->status === 'completed'
                            ? 'bg-green-600'
                            : 'bg-yellow-500 text-slate-950' }}">
                        {{ ucfirst($project->status) }}
                    </span>

                </div>

                <div class="grid grid-cols-2 gap-4 mt-6">

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-400 text-sm">
                            Budget
                        </p>

                        <p class="text-xl font-bold mt-1">
                            ₹{{ number_format($project->budget ?? 0, 2) }}
                        </p>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-400 text-sm">
                            Deadline
                        </p>

                        <p class="text-xl font-bold mt-1">
                            {{ $project->deadline
                                ? \Carbon\Carbon::parse($project->deadline)->format('d M Y')
                                : 'No deadline' }}
                        </p>
                    </div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">

                    @if($conversation)
                        <a href="/chat/{{ $conversation->id }}"
                           class="text-center bg-indigo-600 hover:bg-indigo-700 px-5 py-3 rounded-2xl font-semibold">
                            Send Message
                        </a>
                    @else
                        <span class="text-center bg-slate-800 px-5 py-3 rounded-2xl font-semibold text-slate-400">
                            Chat Unavailable
                        </span>
                    @endif

                    <a href="/projects/{{ $project->id }}/milestones"
                       class="text-center bg-purple-600 hover:bg-purple-700 px-5 py-3 rounded-2xl font-semibold">
                        Milestones
                    </a>

                    <a href="/freelancer/invoices"
                       class="text-center bg-green-600 hover:bg-green-700 px-5 py-3 rounded-2xl font-semibold">
                        Invoices
                    </a>

                </div>

            </div>

        @empty

            <div class="lg:col-span-2 bg-slate-900 border border-white/10 rounded-3xl p-12 text-center">

                <h2 class="text-3xl font-bold mb-4">
                    No Hired Clients Yet
                </h2>

                <p class="text-slate-400 mb-6">
                    When a client accepts your proposal, they will appear here.
                </p>

                <a href="/freelancer/requests"
                   class="inline-block bg-indigo-600 hover:bg-indigo-700 px-6 py-3 rounded-xl font-semibold">
                    Browse Work Requests
                </a>

            </div>

        @endforelse

    </div>

</div>

@include('layouts.dashboard-end')
