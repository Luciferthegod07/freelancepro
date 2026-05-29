@include('layouts.dashboard-start', ['title' => 'Freelancer Workspace'])

@php
    $user = auth()->user();

    $allProjects = \App\Models\Project::where('user_id', $user->id)->latest()->get();
    $allInvoices = \App\Models\Invoice::where('user_id', $user->id)->latest()->get();
    $applications = \App\Models\WorkRequestApplication::where('freelancer_user_id', $user->id)->latest()->get();
    $portfolios = \App\Models\Portfolio::where('user_id', $user->id)->latest()->get();

    $profileFields = [
        $user->profile_image,
        $user->bio,
        $user->skills,
        $user->freelancer_category,
        $user->service_title,
        $user->service_description,
        $user->starting_price,
        $user->hourly_rate,
        $user->experience,
        $user->availability,
    ];

    $completedFields = collect($profileFields)->filter()->count();
    $profilePercent = round(($completedFields / count($profileFields)) * 100);

    $statusColor = $user->status === 'active'
        ? 'bg-green-400'
        : ($user->status === 'busy' ? 'bg-yellow-400' : 'bg-gray-400');

    $statusBadge = $user->status === 'active'
        ? 'bg-green-500/20 text-green-300'
        : ($user->status === 'busy' ? 'bg-yellow-500/20 text-yellow-300' : 'bg-slate-500/20 text-slate-300');

    $paidAmount = $allInvoices->where('status', 'paid')->sum('amount');
    $pendingAmount = $allInvoices->where('status', 'pending')->sum('amount');

    $ongoingProjects = $allProjects->where('status', 'ongoing')->count();
    $completedProjectsCount = $allProjects->where('status', 'completed')->count();

    $approvedApplications = $applications->where('status', 'approved')->count();
    $pendingApplications = $applications->where('status', 'pending')->count();

    $recentProjects = $allProjects->take(4);
    $recentInvoices = $allInvoices->take(4);
    $recentApplications = $applications->take(4);
@endphp

<style>
    button,
    a {
        cursor: pointer;
    }

    button * {
        pointer-events: none;
    }
</style>

<div class="max-w-7xl mx-auto space-y-8">

    <div class="bg-gradient-to-br from-indigo-600/30 to-purple-600/10 border border-indigo-400/20 rounded-3xl p-6 md:p-10 shadow-xl overflow-hidden relative">

        <div class="absolute -right-20 -top-20 w-72 h-72 bg-indigo-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 -bottom-20 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">

            <div class="flex flex-col md:flex-row md:items-center gap-6">

                <img src="{{ $user->profile_image_url }}"
                     class="w-28 h-28 rounded-3xl object-cover border-4 border-white/10 shadow-xl"
                     alt="{{ $user->name }}">

                <div>
                    <div class="flex flex-wrap items-center gap-4 mb-4">

                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 rounded-full {{ $statusColor }}"></span>

                            <span class="capitalize text-slate-300 font-semibold">
                                {{ $user->status ?? 'offline' }}
                            </span>
                        </div>

                        <form method="POST" action="/freelancer/status/update">
                            @csrf

                            @if($user->status === 'active')
                                <input type="hidden" name="status" value="offline">

                                <button type="submit"
                                        aria-label="Switch to offline"
                                        class="relative block w-16 h-8 bg-green-500 rounded-full transition hover:ring-4 hover:ring-green-500/20">
                                    <span class="absolute right-1 top-1 w-6 h-6 bg-white rounded-full transition"></span>
                                </button>
                            @else
                                <input type="hidden" name="status" value="active">

                                <button type="submit"
                                        aria-label="Switch to active"
                                        class="relative block w-16 h-8 bg-slate-600 rounded-full transition hover:ring-4 hover:ring-slate-500/20">
                                    <span class="absolute left-1 top-1 w-6 h-6 bg-white rounded-full transition"></span>
                                </button>
                            @endif
                        </form>

                        <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $statusBadge }}">
                            {{ ucfirst($user->status ?? 'offline') }}
                        </span>

                    </div>

                    <h1 class="text-4xl md:text-5xl font-black">
                        Welcome back, {{ $user->name }}
                    </h1>

                    <p class="text-slate-300 mt-3 max-w-2xl leading-8">
                        Manage proposals, projects, invoices, clients, profile strength and your public portfolio from one professional workspace.
                    </p>
                </div>

            </div>

            <div class="flex flex-col sm:flex-row lg:flex-col gap-3">
                <a href="/freelancer/profile"
                   class="bg-indigo-600 hover:bg-indigo-700 px-6 py-4 rounded-2xl font-bold text-center shadow-xl">
                    Update Profile
                </a>

                <a href="/freelancer/requests"
                   class="bg-slate-950/70 hover:bg-slate-950 border border-white/10 px-6 py-4 rounded-2xl font-bold text-center">
                    Browse Requests
                </a>
            </div>

        </div>

    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl hover:-translate-y-1 transition">
            <p class="text-slate-400 text-sm">
                Active Projects
            </p>

            <h2 class="text-4xl font-black mt-2 text-indigo-400">
                {{ $ongoingProjects }}
            </h2>

            <p class="text-xs text-slate-500 mt-2">
                Currently ongoing
            </p>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl hover:-translate-y-1 transition">
            <p class="text-slate-400 text-sm">
                Completed
            </p>

            <h2 class="text-4xl font-black mt-2 text-green-400">
                {{ $completedProjectsCount }}
            </h2>

            <p class="text-xs text-slate-500 mt-2">
                Finished projects
            </p>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl hover:-translate-y-1 transition">
            <p class="text-slate-400 text-sm">
                Pending Payments
            </p>

            <h2 class="text-2xl md:text-3xl font-black mt-3 text-yellow-400">
                ₹{{ number_format($pendingAmount, 2) }}
            </h2>

            <p class="text-xs text-slate-500 mt-2">
                Unpaid invoices
            </p>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl hover:-translate-y-1 transition">
            <p class="text-slate-400 text-sm">
                Paid Earnings
            </p>

            <h2 class="text-2xl md:text-3xl font-black mt-3 text-green-400">
                ₹{{ number_format($paidAmount, 2) }}
            </h2>

            <p class="text-xs text-slate-500 mt-2">
                Received payments
            </p>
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
                        Latest assigned projects and delivery progress.
                    </p>
                </div>

                <a href="/freelancer/projects"
                   class="bg-indigo-600 hover:bg-indigo-700 px-5 py-3 rounded-xl font-semibold text-center">
                    View Projects
                </a>

            </div>

            <div class="space-y-4">

                @forelse($recentProjects as $project)

                    @php
                        $client = \App\Models\User::find($project->client_id);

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

                            <div>
                                <h3 class="font-bold text-lg">
                                    {{ $project->title }}
                                </h3>

                                <p class="text-slate-400 text-sm mt-1">
                                    Client:
                                    <span class="text-indigo-400">
                                        {{ $client->name ?? 'Client' }}
                                    </span>
                                </p>

                                <p class="text-slate-500 text-sm mt-1">
                                    Budget ₹{{ number_format($project->budget ?? 0, 2) }}
                                    •
                                    {{ $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('d M Y') : 'No deadline' }}
                                </p>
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
                        No projects yet. Apply to work requests to get hired.
                    </div>

                @endforelse

            </div>

        </div>

        <div class="space-y-6">

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <h3 class="text-2xl font-bold">
                    Profile Strength
                </h3>

                <p class="text-slate-400 text-sm mt-1">
                    Complete your profile to attract more clients.
                </p>

                <div class="mt-5">
                    <div class="flex justify-between text-sm mb-2">
                        <span>{{ $profilePercent }}% completed</span>
                        <span class="text-indigo-300">{{ $completedFields }}/{{ count($profileFields) }}</span>
                    </div>

                    <div class="h-3 bg-slate-950 rounded-full overflow-hidden border border-white/10">
                        <div class="h-full bg-indigo-600 rounded-full"
                             style="width: {{ $profilePercent }}%">
                        </div>
                    </div>
                </div>

                <a href="/freelancer/profile"
                   class="inline-block mt-5 bg-indigo-600 hover:bg-indigo-700 px-5 py-3 rounded-xl font-semibold">
                    Improve Profile
                </a>

            </div>

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <h3 class="text-2xl font-bold mb-5">
                    Proposal Status
                </h3>

                <div class="grid grid-cols-2 gap-4">

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-sm">Pending</p>
                        <h4 class="text-3xl font-black mt-2 text-yellow-400">
                            {{ $pendingApplications }}
                        </h4>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-sm">Approved</p>
                        <h4 class="text-3xl font-black mt-2 text-green-400">
                            {{ $approvedApplications }}
                        </h4>
                    </div>

                </div>

            </div>

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <h3 class="text-2xl font-bold mb-5">
                    Portfolio Items
                </h3>

                <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">
                    <p class="text-slate-500 text-sm">
                        Public Work Samples
                    </p>

                    <h4 class="text-4xl font-black mt-2 text-purple-400">
                        {{ $portfolios->count() }}
                    </h4>
                </div>

                <a href="/freelancer/profile"
                   class="inline-block mt-5 text-purple-300 hover:underline">
                    Add portfolio work
                </a>

            </div>

        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

            <h3 class="text-2xl font-bold mb-5">
                Quick Actions
            </h3>

            <div class="space-y-3">

                <a href="/freelancer/requests"
                   class="block bg-indigo-600 hover:bg-indigo-700 rounded-2xl px-5 py-4 font-semibold">
                    Browse Work Requests
                </a>

                <a href="/freelancer/projects/create"
                   class="block bg-emerald-600 hover:bg-emerald-700 rounded-2xl px-5 py-4 font-semibold">
                    Add Manual Project
                </a>

                <a href="/freelancer/invoices/create"
                   class="block bg-purple-600 hover:bg-purple-700 rounded-2xl px-5 py-4 font-semibold">
                    Create Invoice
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
                        Recent Proposals
                    </h3>

                    <p class="text-slate-400 mt-1">
                        Latest work request applications.
                    </p>
                </div>

                <a href="/freelancer/requests"
                   class="bg-slate-800 hover:bg-slate-700 px-5 py-3 rounded-xl font-semibold text-center">
                    Browse More
                </a>

            </div>

            <div class="space-y-4">

                @forelse($recentApplications as $application)

                    @php
                        $workRequest = \App\Models\WorkRequest::find($application->work_request_id);

                        $statusClasses = match($application->status) {
                            'approved' => 'bg-green-500/20 text-green-300',
                            'declined' => 'bg-red-500/20 text-red-300',
                            default => 'bg-yellow-500/20 text-yellow-300',
                        };
                    @endphp

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div>
                            <h4 class="font-bold text-lg">
                                {{ $workRequest->title ?? 'Work Request' }}
                            </h4>

                            <p class="text-slate-400 text-sm mt-1">
                                Proposed Budget:
                                ₹{{ number_format($application->proposed_budget ?? 0, 2) }}
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusClasses }}">
                                {{ ucfirst($application->status) }}
                            </span>

                            @if($workRequest)
                                <a href="/freelancer/requests/{{ $workRequest->id }}"
                                   class="bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-xl text-sm font-semibold">
                                    View
                                </a>
                            @endif
                        </div>

                    </div>

                @empty

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-8 text-center text-slate-400">
                        No proposals submitted yet.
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
                    Track pending and paid invoice records.
                </p>
            </div>

            <a href="/freelancer/invoices"
               class="bg-green-600 hover:bg-green-700 px-5 py-3 rounded-xl font-semibold text-center">
                View Invoices
            </a>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

            @forelse($recentInvoices as $invoice)

                @php
                    $client = \App\Models\User::find($invoice->client_id);
                @endphp

                <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">

                    <p class="text-slate-500 text-sm">
                        {{ $invoice->invoice_number ?? '#' . $invoice->id }}
                    </p>

                    <h4 class="font-bold mt-2">
                        {{ $invoice->project->title ?? 'Project Invoice' }}
                    </h4>

                    <p class="text-slate-400 text-sm mt-2">
                        {{ $client->name ?? 'Client' }}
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
                    No invoices created yet.
                </div>

            @endforelse

        </div>

    </div>

</div>

@include('layouts.dashboard-end')