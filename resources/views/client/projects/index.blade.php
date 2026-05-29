@include('layouts.dashboard-start', ['title' => 'My Projects'])

@php
    $clientRecord = \App\Models\Client::where('email', auth()->user()->email)->first();

    $projects = $clientRecord
        ? \App\Models\Project::where('client_id', $clientRecord->id)->latest()->get()
        : collect();

    $totalProjects = $projects->count();
    $ongoingProjects = $projects->where('status', 'ongoing')->count();
    $completedProjects = $projects->where('status', 'completed')->count();
    $pendingProjects = $projects->where('status', 'pending')->count();
@endphp

<div class="max-w-7xl mx-auto space-y-8">

    <div class="bg-gradient-to-br from-indigo-600/30 to-purple-600/10 border border-indigo-400/20 rounded-3xl p-6 md:p-10 shadow-xl">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <h1 class="text-4xl md:text-5xl font-black">
                    My Projects
                </h1>

                <p class="text-slate-300 mt-4 max-w-2xl leading-8">
                    Track approved projects, hired freelancers, milestones, invoices, deadlines and communication.
                </p>
            </div>

            <a href="/client/requests/create"
               class="bg-indigo-600 hover:bg-indigo-700 px-6 py-4 rounded-2xl font-bold text-center">
                Post New Work
            </a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl">
            <p class="text-slate-400 text-sm">Total Projects</p>
            <h2 class="text-4xl font-black mt-2">{{ $totalProjects }}</h2>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl">
            <p class="text-slate-400 text-sm">Ongoing</p>
            <h2 class="text-4xl font-black mt-2 text-indigo-400">{{ $ongoingProjects }}</h2>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl">
            <p class="text-slate-400 text-sm">Completed</p>
            <h2 class="text-4xl font-black mt-2 text-green-400">{{ $completedProjects }}</h2>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl">
            <p class="text-slate-400 text-sm">Pending</p>
            <h2 class="text-4xl font-black mt-2 text-yellow-400">{{ $pendingProjects }}</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        @forelse($projects as $project)

            @php
                $freelancer = \App\Models\User::find($project->user_id);

                $conversation = $freelancer
                    ? \App\Models\Conversation::where('client_user_id', auth()->id())
                        ->where('freelancer_user_id', $freelancer->id)
                        ->first()
                    : null;

                $invoice = \App\Models\Invoice::where('project_id', $project->id)->latest()->first();

                $statusClasses = match($project->status) {
                    'completed' => 'bg-green-500/20 text-green-300 border-green-500/30',
                    'ongoing' => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/30',
                    'pending' => 'bg-yellow-500/20 text-yellow-300 border-yellow-500/30',
                    default => 'bg-slate-500/20 text-slate-300 border-slate-500/30',
                };

                $progress = match($project->status) {
                    'completed' => 100,
                    'ongoing' => 60,
                    'pending' => 20,
                    default => 10,
                };
            @endphp

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl hover:-translate-y-1 hover:border-indigo-500/40 transition">

                <div class="flex items-start justify-between gap-5">

                    <div class="flex items-start gap-4">

                        <img src="{{ $freelancer?->profile_image_url ?? 'https://ui-avatars.com/api/?name=Freelancer&background=6366f1&color=ffffff' }}"
                             class="w-16 h-16 rounded-2xl object-cover border border-white/10"
                             alt="Freelancer">

                        <div>
                            <h2 class="text-2xl font-bold">
                                {{ $project->title }}
                            </h2>

                            <p class="text-slate-400 mt-1">
                                Freelancer:
                                <span class="text-indigo-400 font-semibold">
                                    {{ $freelancer->name ?? 'Unknown Freelancer' }}
                                </span>
                            </p>
                        </div>

                    </div>

                    <span class="px-4 py-2 rounded-full border text-xs font-bold {{ $statusClasses }}">
                        {{ ucfirst($project->status) }}
                    </span>

                </div>

                <p class="text-slate-400 leading-7 mt-5">
                    {{ \Illuminate\Support\Str::limit($project->description ?? 'No description added.', 180) }}
                </p>

                <div class="mt-6">
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-slate-400">Progress</span>
                        <span class="text-indigo-400 font-bold">{{ $progress }}%</span>
                    </div>

                    <div class="h-3 bg-slate-950 rounded-full overflow-hidden border border-white/10">
                        <div class="h-full bg-indigo-600 rounded-full"
                             style="width: {{ $progress }}%">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-6">

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-xs">Budget</p>
                        <p class="font-bold mt-1">
                            ₹{{ number_format($project->budget ?? 0, 2) }}
                        </p>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-xs">Deadline</p>
                        <p class="font-bold mt-1">
                            {{ $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('d M Y') : 'No deadline' }}
                        </p>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4 col-span-2 md:col-span-1">
                        <p class="text-slate-500 text-xs">Invoice</p>

                        @if($invoice)
                            <p class="font-bold mt-1 capitalize {{ $invoice->status === 'paid' ? 'text-green-400' : 'text-yellow-400' }}">
                                {{ $invoice->status }}
                            </p>
                        @else
                            <p class="font-bold mt-1 text-slate-400">
                                Not generated
                            </p>
                        @endif
                    </div>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-6">

                    @if($conversation)
                        <a href="/chat/{{ $conversation->id }}"
                           class="text-center bg-indigo-600 hover:bg-indigo-700 px-4 py-3 rounded-xl font-semibold">
                            Chat
                        </a>
                    @else
                        <span class="text-center bg-slate-800 px-4 py-3 rounded-xl font-semibold text-slate-400">
                            Chat Locked
                        </span>
                    @endif

                    <a href="/projects/{{ $project->id }}/milestones"
                       class="text-center bg-purple-600 hover:bg-purple-700 px-4 py-3 rounded-xl font-semibold">
                        Milestones
                    </a>

                    <a href="/client/invoices"
                       class="text-center bg-green-600 hover:bg-green-700 px-4 py-3 rounded-xl font-semibold">
                        Invoices
                    </a>

                    @if($freelancer)
                        <a href="/client/freelancers/{{ $freelancer->id }}"
                           class="text-center bg-slate-800 hover:bg-slate-700 px-4 py-3 rounded-xl font-semibold">
                            Profile
                        </a>
                    @else
                        <span class="text-center bg-slate-800 px-4 py-3 rounded-xl font-semibold text-slate-400">
                            Profile
                        </span>
                    @endif

                </div>

            </div>

        @empty

            <div class="xl:col-span-2 bg-slate-900 border border-white/10 rounded-3xl p-12 text-center shadow-xl">

                <div class="w-24 h-24 rounded-full bg-indigo-600/10 flex items-center justify-center mx-auto mb-6 text-4xl">
                    📁
                </div>

                <h2 class="text-3xl font-bold mb-4">
                    No Projects Yet
                </h2>

                <p class="text-slate-400 max-w-xl mx-auto mb-8">
                    Once you approve a freelancer proposal, your project will appear here automatically.
                </p>

                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="/client/requests"
                       class="bg-indigo-600 hover:bg-indigo-700 px-8 py-4 rounded-2xl font-bold">
                        View Work Requests
                    </a>

                    <a href="/client/requests/create"
                       class="bg-purple-600 hover:bg-purple-700 px-8 py-4 rounded-2xl font-bold">
                        Post New Work
                    </a>
                </div>

            </div>

        @endforelse

    </div>

</div>

@include('layouts.dashboard-end')