@include('layouts.dashboard-start', ['title' => 'Hired Freelancers'])

<div class="max-w-7xl mx-auto space-y-8">

    <div class="bg-gradient-to-br from-indigo-600/30 to-purple-600/10 border border-indigo-400/20 rounded-3xl p-6 md:p-10 shadow-xl">

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

            <div>
                <h1 class="text-4xl md:text-5xl font-black">
                    Hired Freelancers
                </h1>

                <p class="text-slate-300 mt-4 max-w-2xl leading-8">
                    Manage your hired freelancers, ongoing work, milestones, chats, invoices and completed project history.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-3">

                <div class="bg-slate-950/70 border border-white/10 rounded-2xl p-4 text-center">
                    <h3 class="text-3xl font-black">
                        {{ $projects->count() }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Total
                    </p>
                </div>

                <div class="bg-slate-950/70 border border-white/10 rounded-2xl p-4 text-center">
                    <h3 class="text-3xl font-black text-indigo-400">
                        {{ $projects->where('status', 'ongoing')->count() }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Ongoing
                    </p>
                </div>

                <div class="bg-slate-950/70 border border-white/10 rounded-2xl p-4 text-center">
                    <h3 class="text-3xl font-black text-green-400">
                        {{ $projects->where('status', 'completed')->count() }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Done
                    </p>
                </div>

            </div>

        </div>

    </div>

    <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h2 class="text-2xl font-bold">
                    Project History
                </h2>

                <p class="text-slate-400 mt-1">
                    Old invoices and milestones remain accessible even after project completion.
                </p>
            </div>

            <a href="/client/invoices"
               class="bg-green-600 hover:bg-green-700 px-6 py-3 rounded-xl font-semibold text-center">
                View All Invoices
            </a>

        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        @forelse($projects as $project)

            @php
                $freelancer = \App\Models\User::find($project->user_id);

                $conversation = null;

                if ($freelancer) {
                    $conversation = \App\Models\Conversation::firstOrCreate([
                        'client_user_id' => auth()->id(),
                        'freelancer_user_id' => $freelancer->id,
                    ]);
                }

                $invoice = \App\Models\Invoice::where('project_id', $project->id)
                    ->where('client_id', $project->client_id)
                    ->latest()
                    ->first();

                $invoiceCount = \App\Models\Invoice::where('project_id', $project->id)
                    ->where('client_id', $project->client_id)
                    ->count();

                $milestoneCount = \App\Models\ProjectMilestone::where('project_id', $project->id)->count();

                $completedMilestones = \App\Models\ProjectMilestone::where('project_id', $project->id)
                    ->where('status', 'approved')
                    ->count();

                $statusClasses = match($project->status) {
                    'completed' => 'bg-green-600/20 text-green-300 border-green-500/20',
                    'ongoing' => 'bg-indigo-600/20 text-indigo-300 border-indigo-500/20',
                    'pending' => 'bg-yellow-600/20 text-yellow-300 border-yellow-500/20',
                    default => 'bg-slate-700 text-slate-300 border-white/10',
                };
            @endphp

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl hover:border-indigo-500/40 transition">

                <div class="flex items-start justify-between gap-4">

                    <div class="min-w-0">

                        <div class="flex items-center gap-3 mb-4">

                            <img src="{{ $freelancer->profile_image_url ?? asset('images/default-avatar.png') }}"
                                 class="w-14 h-14 rounded-2xl object-cover border border-white/10"
                                 alt="{{ $freelancer->name ?? 'Freelancer' }}">

                            <div class="min-w-0">
                                <h2 class="text-2xl font-bold truncate">
                                    {{ $freelancer->name ?? 'Freelancer' }}
                                </h2>

                                <p class="text-indigo-400 text-sm truncate">
                                    {{ $freelancer->freelancer_category ?? 'Freelancer' }}
                                </p>
                            </div>

                        </div>

                        <h3 class="text-xl font-bold text-white">
                            {{ $project->title }}
                        </h3>

                        <p class="text-slate-400 mt-3 leading-7">
                            {{ \Illuminate\Support\Str::limit($project->description, 180) }}
                        </p>

                    </div>

                    <span class="px-4 py-2 rounded-full text-sm font-bold border capitalize {{ $statusClasses }}">
                        {{ $project->status }}
                    </span>

                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-xs">
                            Budget
                        </p>

                        <p class="text-lg font-bold mt-1">
                            ₹{{ number_format($project->budget ?? 0, 2) }}
                        </p>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-xs">
                            Deadline
                        </p>

                        <p class="text-sm font-bold mt-2">
                            {{ $project->deadline
                                ? \Carbon\Carbon::parse($project->deadline)->format('d M Y')
                                : 'Flexible' }}
                        </p>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-xs">
                            Milestones
                        </p>

                        <p class="text-lg font-bold mt-1 text-purple-300">
                            {{ $completedMilestones }}/{{ $milestoneCount }}
                        </p>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-xs">
                            Invoices
                        </p>

                        <p class="text-lg font-bold mt-1 text-green-300">
                            {{ $invoiceCount }}
                        </p>
                    </div>

                </div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-3 mt-6">

                    @if($conversation)
                        <a href="/chat/{{ $conversation->id }}"
                           class="text-center bg-indigo-600 hover:bg-indigo-700 px-4 py-3 rounded-2xl font-semibold">
                            Chat
                        </a>
                    @else
                        <span class="text-center bg-slate-800 px-4 py-3 rounded-2xl font-semibold text-slate-400">
                            No Chat
                        </span>
                    @endif
@if($freelancer)
    <a href="/client/freelancers/{{ $freelancer->id }}"
       class="text-center bg-pink-600 hover:bg-pink-700 px-4 py-3 rounded-2xl font-semibold">
        View Profile
    </a>
@endif
                    <a href="/projects/{{ $project->id }}/milestones"
                       class="text-center bg-purple-600 hover:bg-purple-700 px-4 py-3 rounded-2xl font-semibold">
                        Milestones
                    </a>

                    @if($invoice)
                        <a href="/client/invoices/{{ $invoice->id }}/download"
                           class="text-center bg-green-600 hover:bg-green-700 px-4 py-3 rounded-2xl font-semibold">
                            Download Invoice
                        </a>
                    @else
                        <a href="/client/invoices"
                           class="text-center bg-slate-800 hover:bg-slate-700 px-4 py-3 rounded-2xl font-semibold">
                            View Invoices
                        </a>
                    @endif

                    <a href="/client/invoices"
                       class="text-center bg-slate-800 hover:bg-slate-700 px-4 py-3 rounded-2xl font-semibold">
                        Invoice History
                    </a>

                </div>

                @if($project->status === 'completed')
                    <div class="mt-5 bg-green-600/10 border border-green-500/20 rounded-2xl p-4">
                        <p class="text-green-300 text-sm leading-6">
                            This project is completed. You can still view milestones, download invoices and access full payment history anytime.
                        </p>
                    </div>
                @elseif($project->status === 'ongoing')
                    <div class="mt-5 bg-indigo-600/10 border border-indigo-500/20 rounded-2xl p-4">
                        <p class="text-indigo-300 text-sm leading-6">
                            This work is currently active. Use milestones to track progress and chat to communicate with your freelancer.
                        </p>
                    </div>
                @endif

            </div>

        @empty

            <div class="lg:col-span-2 bg-slate-900 border border-white/10 rounded-3xl p-12 text-center">

                <div class="w-24 h-24 rounded-full bg-indigo-600/10 text-indigo-400 flex items-center justify-center text-5xl mx-auto mb-6">
                    🤝
                </div>

                <h2 class="text-3xl font-bold mb-4">
                    No Freelancers Hired Yet
                </h2>

                <p class="text-slate-400 mb-6 max-w-xl mx-auto">
                    When you approve a freelancer proposal, they will appear here with chat, milestone and invoice access.
                </p>

                <a href="/client/requests"
                   class="inline-block bg-indigo-600 hover:bg-indigo-700 px-6 py-3 rounded-xl font-semibold">
                    View Work Requests
                </a>

            </div>

        @endforelse

    </div>

</div>

@include('layouts.dashboard-end')