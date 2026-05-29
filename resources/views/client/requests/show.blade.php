@include('layouts.dashboard-start', ['title' => 'Request Applications'])

<div class="space-y-8">

    @if(session('success'))
        <div class="bg-green-600 p-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-600 p-4 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
            <div>
                <h2 class="text-3xl font-bold">{{ $workRequest->title }}</h2>

                <p class="text-slate-400 mt-3">
                    {{ $workRequest->description }}
                </p>

                <div class="mt-5 flex flex-wrap gap-3 text-sm">
                    <span class="bg-slate-950 border border-white/10 px-3 py-1 rounded-lg">
                        Budget: ₹{{ $workRequest->budget }}
                    </span>

                    <span class="bg-indigo-600 px-3 py-1 rounded-lg capitalize">
                        {{ $workRequest->status }}
                    </span>

                    @if($workRequest->deadline)
                        <span class="bg-slate-950 border border-white/10 px-3 py-1 rounded-lg">
                            Deadline: {{ $workRequest->deadline }}
                        </span>
                    @endif
                </div>
            </div>

            <a href="/client/requests"
               class="bg-slate-800 hover:bg-slate-700 px-5 py-3 rounded-xl">
                Back to Requests
            </a>
        </div>
    </div>

    <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">
        <h3 class="text-2xl font-bold mb-5">Freelancer Applications</h3>

        <div class="space-y-5">
            @forelse($applications as $application)

                @php
                    $freelancer = \App\Models\User::find($application->freelancer_user_id);

                    $statusClass = $application->status === 'approved'
                        ? 'bg-green-600'
                        : ($application->status === 'declined' ? 'bg-red-600' : 'bg-yellow-600');
                @endphp

                <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">

                        <div>
                            <div class="flex items-center gap-3">
                                <h4 class="text-xl font-bold">
                                    {{ $freelancer->name ?? 'Unknown Freelancer' }}
                                </h4>

                                <span class="px-3 py-1 rounded-lg text-sm capitalize {{ $statusClass }}">
                                    {{ $application->status }}
                                </span>
                            </div>

                            <p class="text-slate-400 mt-1">
                                {{ $freelancer->email ?? '' }}
                            </p>

                            @if($freelancer)
                                <p class="text-yellow-400 mt-2">
                                    ⭐ {{ number_format($freelancer->average_rating ?? 0, 1) }}
                                    <span class="text-slate-500 text-sm">
                                        ({{ $freelancer->total_reviews ?? 0 }} reviews)
                                    </span>
                                </p>

                                <p class="text-slate-300 mt-2">
                                    {{ $freelancer->service_title ?? 'No service title added' }}
                                </p>
                            @endif

                            <p class="text-slate-400 mt-4">
                                {{ $application->message ?? 'No proposal message.' }}
                            </p>

                            <p class="text-indigo-300 font-bold mt-3">
                                Proposed Budget: ₹{{ $application->proposed_budget ?? $workRequest->budget }}
                            </p>
                        </div>

                        @if($application->status === 'pending' && $workRequest->status === 'open')
                            <div class="flex gap-3">
                                <form method="POST" action="/client/applications/{{ $application->id }}/approve">
                                    @csrf
                                    <button type="submit"
                                            class="bg-green-600 hover:bg-green-700 px-5 py-3 rounded-xl">
                                        Approve
                                    </button>
                                </form>

                                <form method="POST" action="/client/applications/{{ $application->id }}/decline">
                                    @csrf
                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 px-5 py-3 rounded-xl">
                                        Decline
                                    </button>
                                </form>
                            </div>
                        @endif

                    </div>
                </div>

            @empty
                <div class="bg-slate-950 border border-white/10 rounded-2xl p-5 text-slate-400">
                    No freelancer applications yet.
                </div>
            @endforelse
        </div>
    </div>

</div>

@include('layouts.dashboard-end')