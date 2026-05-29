@include('layouts.dashboard-start', ['title' => 'Client Workspace'])

@php
    $clientRecord = \App\Models\Client::where('email', auth()->user()->email)->first();

    $projects = $clientRecord
        ? \App\Models\Project::where('client_id', $clientRecord->id)->latest()->get()
        : collect();

    $invoices = $clientRecord
        ? \App\Models\Invoice::where('client_id', $clientRecord->id)->latest()->get()
        : collect();

    $requests = \App\Models\WorkRequest::where('client_user_id', auth()->id())->latest()->get();

    $hiredFreelancers = $projects->pluck('user_id')->unique()->count();

    $pendingProjects = $projects->where('status', 'pending')->count();
    $ongoingProjects = $projects->where('status', 'ongoing')->count();
    $completedProjects = $projects->where('status', 'completed')->count();

    $openRequests = $requests->where('status', 'open')->count();
    $assignedRequests = $requests->where('status', 'assigned')->count();

    $pendingInvoices = $invoices->where('status', 'pending')->sum('amount');
    $paidInvoices = $invoices->where('status', 'paid')->sum('amount');

    $recentProjects = $projects->take(4);
    $recentInvoices = $invoices->take(4);
    $recentRequests = $requests->take(4);
@endphp

<div class="max-w-7xl mx-auto space-y-8">

    <div class="bg-gradient-to-br from-indigo-600/30 to-purple-600/10 border border-indigo-400/20 rounded-3xl p-6 md:p-10 shadow-xl overflow-hidden relative">

        <div class="absolute -right-20 -top-20 w-72 h-72 bg-indigo-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 -bottom-20 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">

            <div>
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/10 px-4 py-2 rounded-full text-sm text-indigo-200 mb-5">
                    <span class="w-2 h-2 rounded-full bg-green-400"></span>
                    Client Control Center
                </div>

                <h1 class="text-4xl md:text-5xl font-black">
                    Welcome back, {{ auth()->user()->name }}
                </h1>

                <p class="text-slate-300 mt-4 max-w-2xl leading-8">
                    Post work requests, discover freelancers, approve proposals, track projects, review invoices and manage your freelance workflow from one place.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="/client/requests/create"
                   class="bg-indigo-600 hover:bg-indigo-700 px-6 py-4 rounded-2xl font-bold text-center shadow-xl">
                    Post New Request
                </a>

                <a href="/client/freelancers"
                   class="bg-slate-950/70 hover:bg-slate-950 border border-white/10 px-6 py-4 rounded-2xl font-bold text-center">
                    Find Freelancers
                </a>
            </div>

        </div>

    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl hover:-translate-y-1 transition">
            <p class="text-slate-400 text-sm">Total Projects</p>
            <h2 class="text-4xl font-black mt-2">{{ $projects->count() }}</h2>
            <p class="text-xs text-slate-500 mt-2">All approved projects</p>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl hover:-translate-y-1 transition">
            <p class="text-slate-400 text-sm">Ongoing</p>
            <h2 class="text-4xl font-black mt-2 text-indigo-400">{{ $ongoingProjects }}</h2>
            <p class="text-xs text-slate-500 mt-2">Currently active</p>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl hover:-translate-y-1 transition">
            <p class="text-slate-400 text-sm">Hired Freelancers</p>
            <h2 class="text-4xl font-black mt-2 text-green-400">{{ $hiredFreelancers }}</h2>
            <p class="text-xs text-slate-500 mt-2">Unique hired talent</p>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl hover:-translate-y-1 transition">
            <p class="text-slate-400 text-sm">Pending Payments</p>
            <h2 class="text-2xl md:text-3xl font-black mt-3 text-yellow-400">
                ₹{{ number_format($pendingInvoices, 2) }}
            </h2>
            <p class="text-xs text-slate-500 mt-2">Unpaid invoices</p>
        </div>

    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <div class="xl:col-span-2 bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-bold">
                        Project Overview
                    </h2>

                    <p class="text-slate-400 mt-1">
                        Latest approved work and project progress.
                    </p>
                </div>

                <a href="/client/projects"
                   class="bg-indigo-600 hover:bg-indigo-700 px-5 py-3 rounded-xl font-semibold text-center">
                    View All
                </a>
            </div>

            <div class="space-y-4">

                @forelse($recentProjects as $project)

                    @php
                        $freelancer = \App\Models\User::find($project->user_id);

                        $statusClasses = match($project->status) {
                            'completed' => 'bg-green-500/20 text-green-300',
                            'ongoing' => 'bg-indigo-500/20 text-indigo-300',
                            'pending' => 'bg-yellow-500/20 text-yellow-300',
                            default => 'bg-slate-500/20 text-slate-300',
                        };

                        $progress = match($project->status) {
                            'completed' => 100,
                            'ongoing' => 60,
                            'pending' => 20,
                            default => 10,
                        };
                    @endphp

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">

                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">

                            <div class="flex items-start gap-4">

                                <img src="{{ $freelancer?->profile_image_url ?? 'https://ui-avatars.com/api/?name=Freelancer&background=6366f1&color=ffffff' }}"
                                     class="w-12 h-12 rounded-xl object-cover border border-white/10"
                                     alt="Freelancer">

                                <div>
                                    <h3 class="font-bold text-lg">
                                        {{ $project->title }}
                                    </h3>

                                    <p class="text-slate-400 text-sm mt-1">
                                        Freelancer:
                                        <span class="text-indigo-400">
                                            {{ $freelancer->name ?? 'Unknown' }}
                                        </span>
                                    </p>
                                </div>

                            </div>

                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusClasses }}">
                                {{ ucfirst($project->status) }}
                            </span>

                        </div>

                        <div class="mt-4">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-slate-500">Progress</span>
                                <span class="text-indigo-400 font-bold">{{ $progress }}%</span>
                            </div>

                            <div class="h-2 bg-slate-900 rounded-full overflow-hidden">
                                <div class="h-full bg-indigo-600 rounded-full"
                                     style="width: {{ $progress }}%">
                                </div>
                            </div>
                        </div>

                    </div>

                @empty

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-8 text-center text-slate-400">
                        No projects yet. Approve a freelancer proposal to start.
                    </div>

                @endforelse

            </div>

        </div>

        <div class="space-y-6">

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <h3 class="text-2xl font-bold mb-5">
                    Work Request Status
                </h3>

                <div class="grid grid-cols-2 gap-4">

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-sm">Open</p>
                        <h4 class="text-3xl font-black mt-2 text-yellow-400">{{ $openRequests }}</h4>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-sm">Assigned</p>
                        <h4 class="text-3xl font-black mt-2 text-green-400">{{ $assignedRequests }}</h4>
                    </div>

                </div>

            </div>

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <h3 class="text-2xl font-bold mb-5">
                    Payment Summary
                </h3>

                <div class="space-y-4">
                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-sm">Pending</p>
                        <h4 class="text-2xl font-black mt-2 text-yellow-400">
                            ₹{{ number_format($pendingInvoices, 2) }}
                        </h4>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-sm">Paid</p>
                        <h4 class="text-2xl font-black mt-2 text-green-400">
                            ₹{{ number_format($paidInvoices, 2) }}
                        </h4>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

            <h3 class="text-2xl font-bold mb-5">
                Quick Actions
            </h3>

            <div class="space-y-3">
                <a href="/client/requests/create"
                   class="block bg-indigo-600 hover:bg-indigo-700 rounded-2xl px-5 py-4 font-semibold">
                    Post Work Request
                </a>

                <a href="/client/freelancers"
                   class="block bg-slate-950 border border-white/10 hover:bg-slate-800 rounded-2xl px-5 py-4 font-semibold">
                    Browse Freelancers
                </a>

                <a href="/client/hired-freelancers"
                   class="block bg-slate-950 border border-white/10 hover:bg-slate-800 rounded-2xl px-5 py-4 font-semibold">
                    Hired Freelancers
                </a>

                <a href="/complaints/create"
                   class="block bg-red-600/20 border border-red-500/20 hover:bg-red-600/30 text-red-300 rounded-2xl px-5 py-4 font-semibold">
                    Submit Complaint
                </a>
            </div>

        </div>

        <div class="lg:col-span-2 bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-2xl font-bold">
                        Recent Work Requests
                    </h3>

                    <p class="text-slate-400 mt-1">
                        Latest requests and proposal activity.
                    </p>
                </div>

                <a href="/client/requests"
                   class="bg-slate-800 hover:bg-slate-700 px-5 py-3 rounded-xl font-semibold text-center">
                    View Requests
                </a>
            </div>

            <div class="space-y-4">

                @forelse($recentRequests as $request)

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div>
                            <h4 class="font-bold text-lg">
                                {{ $request->title }}
                            </h4>

                            <p class="text-slate-400 text-sm mt-1">
                                Budget ₹{{ number_format($request->budget ?? 0, 2) }}
                                •
                                {{ $request->deadline ? \Carbon\Carbon::parse($request->deadline)->format('d M Y') : 'No deadline' }}
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                {{ $request->status === 'assigned'
                                    ? 'bg-green-500/20 text-green-300'
                                    : 'bg-yellow-500/20 text-yellow-300' }}">
                                {{ ucfirst($request->status) }}
                            </span>

                            <a href="/client/requests/{{ $request->id }}"
                               class="bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-xl text-sm font-semibold">
                                View
                            </a>
                        </div>

                    </div>

                @empty

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-8 text-center text-slate-400">
                        No work requests posted yet.
                    </div>

                @endforelse

            </div>

        </div>

    </div>

    <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h3 class="text-2xl font-bold">
                    Recent Invoices
                </h3>

                <p class="text-slate-400 mt-1">
                    Track pending and paid freelancer invoices.
                </p>
            </div>

            <a href="/client/invoices"
               class="bg-green-600 hover:bg-green-700 px-5 py-3 rounded-xl font-semibold text-center">
                View Invoices
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

            @forelse($recentInvoices as $invoice)

                @php
                    $freelancer = \App\Models\User::find($invoice->user_id);
                @endphp

                <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">

                    <p class="text-slate-500 text-sm">
                        {{ $invoice->invoice_number }}
                    </p>

                    <h4 class="font-bold mt-2">
                        {{ $invoice->project->title ?? 'Project Invoice' }}
                    </h4>

                    <p class="text-slate-400 text-sm mt-2">
                        {{ $freelancer->name ?? 'Freelancer' }}
                    </p>

                    <div class="flex items-center justify-between mt-5">
                        <p class="font-black text-lg">
                            ₹{{ number_format($invoice->amount ?? 0, 2) }}
                        </p>

                        <span class="px-3 py-1 rounded-full text-xs font-bold
                            {{ $invoice->status === 'paid'
                                ? 'bg-green-500/20 text-green-300'
                                : 'bg-yellow-500/20 text-yellow-300' }}">
                            {{ ucfirst($invoice->status) }}
                        </span>
                    </div>

                </div>

            @empty

                <div class="md:col-span-2 xl:col-span-4 bg-slate-950 border border-white/10 rounded-2xl p-8 text-center text-slate-400">
                    No invoices generated yet.
                </div>

            @endforelse

        </div>

    </div>

</div>

@include('layouts.dashboard-end')