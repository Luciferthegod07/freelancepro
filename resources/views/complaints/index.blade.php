@include('layouts.dashboard-start', ['title' => 'My Complaints'])

<div class="max-w-7xl mx-auto space-y-8">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

        <div>
            <h1 class="text-4xl font-bold">
                My Complaints
            </h1>

            <p class="text-slate-400 mt-2">
                Track your submitted complaints and admin responses.
            </p>
        </div>

        <a href="/complaints/create"
           class="bg-red-600 hover:bg-red-700 px-6 py-3 rounded-2xl font-bold shadow-xl transition">
            Submit Complaint
        </a>

    </div>

    @if(session('success'))
        <div class="bg-green-600 border border-green-500 rounded-2xl p-5 shadow-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-6">

        @forelse($complaints as $complaint)

            @php
                $statusClasses = match($complaint->status) {
                    'open' => 'bg-yellow-500/20 text-yellow-300 border-yellow-500/30',
                    'reviewing' => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/30',
                    'resolved' => 'bg-green-500/20 text-green-300 border-green-500/30',
                    default => 'bg-slate-500/20 text-slate-300 border-slate-500/30',
                };
            @endphp

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">

                    <div class="flex-1">

                        <div class="flex flex-wrap items-center gap-3">

                            <span class="px-4 py-2 rounded-full border text-sm font-semibold {{ $statusClasses }}">
                                {{ ucfirst($complaint->status) }}
                            </span>

                            <span class="text-slate-500 text-sm">
                                {{ $complaint->created_at->format('d M Y • h:i A') }}
                            </span>

                        </div>

                        <h2 class="text-3xl font-bold mt-5">
                            {{ $complaint->subject }}
                        </h2>

                        <div class="mt-3 flex flex-wrap gap-3">

                            <span class="bg-slate-800 border border-white/10 px-4 py-2 rounded-xl text-sm text-slate-300">
                                {{ $complaint->category }}
                            </span>

                            @if($complaint->againstUser)
                                <span class="bg-red-500/10 border border-red-500/20 px-4 py-2 rounded-xl text-sm text-red-300">
                                    Against:
                                    {{ $complaint->againstUser->name }}
                                </span>
                            @endif

                        </div>

                        <div class="mt-6 bg-slate-950 border border-white/10 rounded-2xl p-5">
                            <p class="text-slate-300 leading-8 whitespace-pre-line">
                                {{ $complaint->message }}
                            </p>
                        </div>

                        @if($complaint->admin_reply)

                            <div class="mt-6 bg-indigo-600/10 border border-indigo-500/20 rounded-2xl p-5">

                                <div class="flex items-center gap-3 mb-4">

                                    <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center font-bold">
                                        A
                                    </div>

                                    <div>
                                        <h3 class="font-bold">
                                            Admin Reply
                                        </h3>

                                        <p class="text-xs text-slate-400">
                                            Support Team Response
                                        </p>
                                    </div>

                                </div>

                                <p class="text-slate-200 leading-8 whitespace-pre-line">
                                    {{ $complaint->admin_reply }}
                                </p>

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-12 text-center">

                <div class="w-24 h-24 rounded-full bg-red-600/10 flex items-center justify-center mx-auto mb-6 text-4xl">
                    ⚠️
                </div>

                <h2 class="text-3xl font-bold mb-4">
                    No Complaints Submitted
                </h2>

                <p class="text-slate-400 mb-8 max-w-xl mx-auto">
                    If you face payment disputes, freelancer/client issues, or technical problems,
                    you can contact the admin privately here.
                </p>

                <a href="/complaints/create"
                   class="inline-block bg-red-600 hover:bg-red-700 px-8 py-4 rounded-2xl font-bold shadow-xl transition">
                    Submit First Complaint
                </a>

            </div>

        @endforelse

    </div>

</div>

@include('layouts.dashboard-end')