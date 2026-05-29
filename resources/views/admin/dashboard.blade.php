@include('layouts.dashboard-start', ['title' => 'Admin Analytics'])

@php
    $totalUsers = \App\Models\User::count();
    $totalFreelancers = \App\Models\User::where('role', 'freelancer')->count();
    $totalClients = \App\Models\User::where('role', 'client')->count();
    $totalAdmins = \App\Models\User::where('role', 'admin')->count();

    $activeFreelancers = \App\Models\User::where('role', 'freelancer')->where('status', 'active')->count();
    $busyFreelancers = \App\Models\User::where('role', 'freelancer')->where('status', 'busy')->count();
    $offlineFreelancers = \App\Models\User::where('role', 'freelancer')->where('status', 'offline')->count();

    $totalProjects = \App\Models\Project::count();
    $activeProjects = \App\Models\Project::where('status', 'ongoing')->count();
    $completedProjects = \App\Models\Project::where('status', 'completed')->count();
    $pendingProjects = \App\Models\Project::where('status', 'pending')->count();

    $totalInvoices = \App\Models\Invoice::count();
    $totalRevenue = \App\Models\Invoice::where('status', 'paid')->sum('amount');
    $pendingInvoiceAmount = \App\Models\Invoice::where('status', 'pending')->sum('amount');
    $pendingInvoices = \App\Models\Invoice::where('status', 'pending')->count();

    $openRequests = \App\Models\WorkRequest::where('status', 'open')->count();
    $assignedRequests = \App\Models\WorkRequest::where('status', 'assigned')->count();

    $totalComplaints = \App\Models\Complaint::count();
    $openComplaints = \App\Models\Complaint::where('status', 'open')->count();
    $reviewingComplaints = \App\Models\Complaint::where('status', 'reviewing')->count();
    $resolvedComplaints = \App\Models\Complaint::where('status', 'resolved')->count();

    $recentUsers = \App\Models\User::latest()->take(5)->get();
    $recentProjects = \App\Models\Project::latest()->take(5)->get();
    $recentComplaints = \App\Models\Complaint::latest()->take(5)->get();
    $recentInvoices = \App\Models\Invoice::latest()->take(5)->get();
    $recentActivities = \App\Models\ActivityLog::latest()->take(6)->get();

    $userChartMax = max($totalUsers, 1);
    $projectChartMax = max($totalProjects, 1);
    $complaintChartMax = max($totalComplaints, 1);
    $freelancerChartMax = max($totalFreelancers, 1);

    $clientPercent = round(($totalClients / $userChartMax) * 100);
    $freelancerPercent = round(($totalFreelancers / $userChartMax) * 100);
    $adminPercent = round(($totalAdmins / $userChartMax) * 100);

    $completedProjectPercent = round(($completedProjects / $projectChartMax) * 100);
    $activeProjectPercent = round(($activeProjects / $projectChartMax) * 100);
    $pendingProjectPercent = round(($pendingProjects / $projectChartMax) * 100);

    $openComplaintPercent = round(($openComplaints / $complaintChartMax) * 100);
    $reviewingComplaintPercent = round(($reviewingComplaints / $complaintChartMax) * 100);
    $resolvedComplaintPercent = round(($resolvedComplaints / $complaintChartMax) * 100);

    $activeFreelancerPercent = round(($activeFreelancers / $freelancerChartMax) * 100);
    $busyFreelancerPercent = round(($busyFreelancers / $freelancerChartMax) * 100);
    $offlineFreelancerPercent = round(($offlineFreelancers / $freelancerChartMax) * 100);

    $monthlyLabels = [];
    $monthlyRevenueData = [];
    $monthlyProjectData = [];
    $monthlyUserData = [];

    for ($i = 5; $i >= 0; $i--) {
        $month = now()->subMonths($i);

        $monthlyLabels[] = $month->format('M Y');

        $monthlyRevenueData[] = \App\Models\Invoice::where('status', 'paid')
            ->whereYear('created_at', $month->year)
            ->whereMonth('created_at', $month->month)
            ->sum('amount');

        $monthlyProjectData[] = \App\Models\Project::whereYear('created_at', $month->year)
            ->whereMonth('created_at', $month->month)
            ->count();

        $monthlyUserData[] = \App\Models\User::whereYear('created_at', $month->year)
            ->whereMonth('created_at', $month->month)
            ->count();
    }
@endphp

<div class="max-w-7xl mx-auto space-y-8">

    <div class="bg-gradient-to-br from-indigo-600/30 to-purple-600/10 border border-indigo-400/20 rounded-3xl p-6 md:p-10 shadow-xl overflow-hidden relative">

        <div class="absolute -right-20 -top-20 w-72 h-72 bg-indigo-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 -bottom-20 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">

            <div>
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/10 px-4 py-2 rounded-full text-sm text-indigo-200 mb-5">
                    <span class="w-2 h-2 rounded-full bg-green-400"></span>
                    Platform Running
                </div>

                <h1 class="text-4xl md:text-5xl font-black">
                    Admin Analytics Dashboard
                </h1>

                <p class="text-slate-300 mt-4 max-w-2xl leading-8">
                    Monitor users, revenue, projects, complaints, invoices, freelancer activity and platform health.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="/admin/users"
                   class="bg-indigo-600 hover:bg-indigo-700 px-6 py-4 rounded-2xl font-bold text-center shadow-xl">
                    Manage Users
                </a>

                <a href="/admin/activity"
                   class="bg-slate-950/70 hover:bg-slate-950 border border-white/10 px-6 py-4 rounded-2xl font-bold text-center">
                    Activity Logs
                </a>

                <a href="/admin/complaints"
                   class="bg-red-600/20 hover:bg-red-600/30 border border-red-500/20 text-red-300 px-6 py-4 rounded-2xl font-bold text-center">
                    Complaints
                </a>
            </div>

        </div>

    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl hover:-translate-y-1 transition">
            <p class="text-slate-400 text-sm">Total Users</p>
            <h2 class="text-4xl font-black mt-2">{{ $totalUsers }}</h2>
            <p class="text-xs text-slate-500 mt-2">{{ $totalAdmins }} admin accounts</p>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl hover:-translate-y-1 transition">
            <p class="text-slate-400 text-sm">Freelancers</p>
            <h2 class="text-4xl font-black mt-2 text-indigo-400">{{ $totalFreelancers }}</h2>
            <p class="text-xs text-slate-500 mt-2">{{ $activeFreelancers }} active now</p>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl hover:-translate-y-1 transition">
            <p class="text-slate-400 text-sm">Clients</p>
            <h2 class="text-4xl font-black mt-2 text-purple-400">{{ $totalClients }}</h2>
            <p class="text-xs text-slate-500 mt-2">Registered buyers</p>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl hover:-translate-y-1 transition">
            <p class="text-slate-400 text-sm">Paid Revenue</p>
            <h2 class="text-2xl md:text-3xl font-black mt-3 text-green-400">
                ₹{{ number_format($totalRevenue, 2) }}
            </h2>
            <p class="text-xs text-slate-500 mt-2">Confirmed invoice payments</p>
        </div>

    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <div class="xl:col-span-2 bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-bold">
                        Revenue & Growth Charts
                    </h2>

                    <p class="text-slate-400 mt-1">
                        Visual monthly overview of revenue, projects and users.
                    </p>
                </div>

                <span class="bg-green-600/20 text-green-300 px-4 py-2 rounded-xl text-sm font-bold">
                    Chart.js Live
                </span>
            </div>

            <div class="bg-slate-950 border border-white/10 rounded-3xl p-5">
                <canvas id="revenueChart" height="130"></canvas>
            </div>

        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

            <h2 class="text-2xl font-bold mb-6">
                User Role Split
            </h2>

            <div class="bg-slate-950 border border-white/10 rounded-3xl p-5">
                <canvas id="userRoleChart" height="240"></canvas>
            </div>

        </div>

    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

            <h2 class="text-2xl font-bold mb-6">
                Project Status Chart
            </h2>

            <div class="bg-slate-950 border border-white/10 rounded-3xl p-5">
                <canvas id="projectStatusChart" height="180"></canvas>
            </div>

        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

            <h2 class="text-2xl font-bold mb-6">
                Complaint Status Chart
            </h2>

            <div class="bg-slate-950 border border-white/10 rounded-3xl p-5">
                <canvas id="complaintStatusChart" height="180"></canvas>
            </div>

        </div>

    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <div class="xl:col-span-2 bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-2xl font-bold">
                        Platform Analytics
                    </h2>

                    <p class="text-slate-400 mt-1">
                        Visual overview of users, projects, requests and invoices.
                    </p>
                </div>

                <a href="/admin/users"
                   class="bg-indigo-600 hover:bg-indigo-700 px-5 py-3 rounded-xl font-semibold text-center">
                    Manage Platform
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="bg-slate-950 border border-white/10 rounded-3xl p-6">
                    <h3 class="text-xl font-bold mb-5">User Distribution</h3>

                    <div class="space-y-5">
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span>Clients</span>
                                <span class="text-purple-400">{{ $totalClients }}</span>
                            </div>

                            <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-purple-500 rounded-full" style="width: {{ $clientPercent }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span>Freelancers</span>
                                <span class="text-indigo-400">{{ $totalFreelancers }}</span>
                            </div>

                            <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-indigo-500 rounded-full" style="width: {{ $freelancerPercent }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span>Admins</span>
                                <span class="text-red-400">{{ $totalAdmins }}</span>
                            </div>

                            <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-red-500 rounded-full" style="width: {{ $adminPercent }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-950 border border-white/10 rounded-3xl p-6">
                    <h3 class="text-xl font-bold mb-5">Project Status</h3>

                    <div class="space-y-5">
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span>Completed</span>
                                <span class="text-green-400">{{ $completedProjects }}</span>
                            </div>

                            <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-green-500 rounded-full" style="width: {{ $completedProjectPercent }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span>Ongoing</span>
                                <span class="text-indigo-400">{{ $activeProjects }}</span>
                            </div>

                            <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-indigo-500 rounded-full" style="width: {{ $activeProjectPercent }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span>Pending</span>
                                <span class="text-yellow-400">{{ $pendingProjects }}</span>
                            </div>

                            <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-yellow-500 rounded-full" style="width: {{ $pendingProjectPercent }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-950 border border-white/10 rounded-3xl p-6">
                    <h3 class="text-xl font-bold mb-5">Freelancer Availability</h3>

                    <div class="space-y-5">
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span>Active</span>
                                <span class="text-green-400">{{ $activeFreelancers }}</span>
                            </div>

                            <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-green-500 rounded-full" style="width: {{ $activeFreelancerPercent }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span>Busy</span>
                                <span class="text-yellow-400">{{ $busyFreelancers }}</span>
                            </div>

                            <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-yellow-500 rounded-full" style="width: {{ $busyFreelancerPercent }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span>Offline</span>
                                <span class="text-slate-400">{{ $offlineFreelancers }}</span>
                            </div>

                            <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-slate-500 rounded-full" style="width: {{ $offlineFreelancerPercent }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-950 border border-white/10 rounded-3xl p-6">
                    <h3 class="text-xl font-bold mb-5">Complaint Resolution</h3>

                    <div class="space-y-5">
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span>Open</span>
                                <span class="text-yellow-400">{{ $openComplaints }}</span>
                            </div>

                            <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-yellow-500 rounded-full" style="width: {{ $openComplaintPercent }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span>Reviewing</span>
                                <span class="text-indigo-400">{{ $reviewingComplaints }}</span>
                            </div>

                            <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-indigo-500 rounded-full" style="width: {{ $reviewingComplaintPercent }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span>Resolved</span>
                                <span class="text-green-400">{{ $resolvedComplaints }}</span>
                            </div>

                            <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-green-500 rounded-full" style="width: {{ $resolvedComplaintPercent }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <div class="space-y-6">

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <h3 class="text-2xl font-bold mb-5">
                    Marketplace Health
                </h3>

                <div class="grid grid-cols-2 gap-4">

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-sm">Projects</p>
                        <h3 class="text-3xl font-black mt-2">{{ $totalProjects }}</h3>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-sm">Invoices</p>
                        <h3 class="text-3xl font-black mt-2">{{ $totalInvoices }}</h3>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-sm">Open Requests</p>
                        <h3 class="text-3xl font-black mt-2 text-yellow-400">{{ $openRequests }}</h3>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-sm">Assigned</p>
                        <h3 class="text-3xl font-black mt-2 text-green-400">{{ $assignedRequests }}</h3>
                    </div>

                </div>

            </div>

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <h3 class="text-2xl font-bold mb-5">
                    Finance Summary
                </h3>

                <div class="space-y-4">

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">
                        <p class="text-slate-500 text-sm">Paid Revenue</p>
                        <h4 class="text-2xl font-black mt-2 text-green-400">
                            ₹{{ number_format($totalRevenue, 2) }}
                        </h4>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">
                        <p class="text-slate-500 text-sm">Pending Amount</p>
                        <h4 class="text-2xl font-black mt-2 text-yellow-400">
                            ₹{{ number_format($pendingInvoiceAmount, 2) }}
                        </h4>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">
                        <p class="text-slate-500 text-sm">Pending Invoices</p>
                        <h4 class="text-3xl font-black mt-2">
                            {{ $pendingInvoices }}
                        </h4>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-2xl font-bold">
                        Recent Users
                    </h3>

                    <p class="text-slate-400 mt-1">
                        Latest registered accounts.
                    </p>
                </div>

                <a href="/admin/users"
                   class="text-indigo-400 hover:underline text-sm">
                    View All
                </a>
            </div>

            <div class="space-y-4">

                @forelse($recentUsers as $user)

                    @php
                        $roleClasses = match($user->role) {
                            'admin' => 'bg-red-500/20 text-red-300',
                            'freelancer' => 'bg-indigo-500/20 text-indigo-300',
                            'client' => 'bg-purple-500/20 text-purple-300',
                            default => 'bg-slate-500/20 text-slate-300',
                        };

                        $statusColor = $user->status === 'active'
                            ? 'bg-green-400'
                            : ($user->status === 'busy' ? 'bg-yellow-400' : 'bg-slate-400');
                    @endphp

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-5 flex items-center justify-between gap-4">

                        <div class="flex items-center gap-4 min-w-0">

                            <img src="{{ $user->profile_image_url }}"
                                 class="w-12 h-12 rounded-xl object-cover border border-white/10"
                                 alt="{{ $user->name }}">

                            <div class="min-w-0">
                                <h4 class="font-bold truncate">
                                    {{ $user->name }}
                                </h4>

                                <p class="text-slate-400 text-sm truncate">
                                    {{ $user->email }}
                                </p>
                            </div>

                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <span class="px-3 py-1 rounded-full text-xs font-bold capitalize {{ $roleClasses }}">
                                {{ $user->role }}
                            </span>

                            <span class="w-3 h-3 rounded-full {{ $statusColor }}"></span>
                        </div>

                    </div>

                @empty

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-8 text-slate-400 text-center">
                        No users found.
                    </div>

                @endforelse

            </div>

        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-2xl font-bold">
                        Recent Platform Activity
                    </h3>

                    <p class="text-slate-400 mt-1">
                        Latest tracked actions across the system.
                    </p>
                </div>

                <a href="/admin/activity"
                   class="text-indigo-400 hover:underline text-sm">
                    View All
                </a>
            </div>

            <div class="space-y-4">

                @forelse($recentActivities as $activity)

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">

                        <div class="flex items-start gap-4">

                            <div class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0 {{ $activity->color ?? 'bg-indigo-600' }}">
                                {{ $activity->icon ?? '•' }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <h4 class="font-bold">
                                    {{ $activity->action }}
                                </h4>

                                <p class="text-slate-400 text-sm mt-1 leading-6">
                                    {{ $activity->description }}
                                </p>

                                <p class="text-slate-500 text-xs mt-2">
                                    {{ $activity->created_at->diffForHumans() }}
                                </p>
                            </div>

                        </div>

                    </div>

                @empty

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-8 text-slate-400 text-center">
                        No activity found.
                    </div>

                @endforelse

            </div>

        </div>

    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-2xl font-bold">
                        Recent Complaints
                    </h3>

                    <p class="text-slate-400 mt-1">
                        Latest private support reports.
                    </p>
                </div>

                <a href="/admin/complaints"
                   class="text-red-400 hover:underline text-sm">
                    View All
                </a>
            </div>

            <div class="space-y-4">

                @forelse($recentComplaints as $complaint)

                    @php
                        $statusClasses = match($complaint->status) {
                            'open' => 'bg-yellow-500/20 text-yellow-300',
                            'reviewing' => 'bg-indigo-500/20 text-indigo-300',
                            'resolved' => 'bg-green-500/20 text-green-300',
                            default => 'bg-slate-500/20 text-slate-300',
                        };
                    @endphp

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">

                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="font-bold">
                                    {{ $complaint->subject }}
                                </h4>

                                <p class="text-slate-400 text-sm mt-1">
                                    By {{ $complaint->user->name ?? 'Unknown User' }}
                                </p>
                            </div>

                            <span class="px-3 py-1 rounded-full text-xs font-bold capitalize {{ $statusClasses }}">
                                {{ $complaint->status }}
                            </span>
                        </div>

                        <a href="/admin/complaints/{{ $complaint->id }}"
                           class="inline-block mt-4 text-indigo-400 hover:underline text-sm">
                            Review complaint
                        </a>

                    </div>

                @empty

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-8 text-slate-400 text-center">
                        No complaints submitted yet.
                    </div>

                @endforelse

            </div>

        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-2xl font-bold">
                        Recent Invoices
                    </h3>

                    <p class="text-slate-400 mt-1">
                        Latest invoice activity.
                    </p>
                </div>
            </div>

            <div class="space-y-4">

                @forelse($recentInvoices as $invoice)

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">

                        <div class="flex items-start justify-between gap-4">

                            <div>
                                <h4 class="font-bold">
                                    {{ $invoice->invoice_number ?? '#' . $invoice->id }}
                                </h4>

                                <p class="text-slate-400 text-sm mt-1">
                                    ₹{{ number_format($invoice->amount ?? 0, 2) }}
                                </p>
                            </div>

                            <span class="px-3 py-1 rounded-full text-xs font-bold capitalize
                                {{ $invoice->status === 'paid'
                                    ? 'bg-green-500/20 text-green-300'
                                    : 'bg-yellow-500/20 text-yellow-300' }}">
                                {{ $invoice->status }}
                            </span>

                        </div>

                    </div>

                @empty

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-8 text-slate-400 text-center">
                        No invoices found.
                    </div>

                @endforelse

            </div>

        </div>

    </div>

    <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

        <h3 class="text-2xl font-bold mb-5">
            Admin Quick Actions
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">

            <a href="/admin/users"
               class="bg-indigo-600 hover:bg-indigo-700 rounded-2xl p-5 font-bold text-center transition">
                Manage Users
            </a>

            <a href="/admin/complaints"
               class="bg-red-600 hover:bg-red-700 rounded-2xl p-5 font-bold text-center transition">
                Complaints
            </a>

            <a href="/admin/activity"
               class="bg-purple-600 hover:bg-purple-700 rounded-2xl p-5 font-bold text-center transition">
                Activity
            </a>

            <a href="/dashboard"
               class="bg-slate-800 hover:bg-slate-700 rounded-2xl p-5 font-bold text-center transition">
                Refresh
            </a>

            <a href="/"
               class="bg-green-600 hover:bg-green-700 rounded-2xl p-5 font-bold text-center transition">
                Homepage
            </a>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const monthlyLabels = @json($monthlyLabels);
    const monthlyRevenueData = @json($monthlyRevenueData);
    const monthlyProjectData = @json($monthlyProjectData);
    const monthlyUserData = @json($monthlyUserData);

    const textColor = '#cbd5e1';
    const gridColor = 'rgba(255,255,255,0.08)';

    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: monthlyLabels,
            datasets: [
                {
                    label: 'Revenue',
                    data: monthlyRevenueData,
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34,197,94,0.15)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Projects',
                    data: monthlyProjectData,
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99,102,241,0.15)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Users',
                    data: monthlyUserData,
                    borderColor: '#a855f7',
                    backgroundColor: 'rgba(168,85,247,0.15)',
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: {
                        color: textColor
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: textColor
                    },
                    grid: {
                        color: gridColor
                    }
                },
                y: {
                    ticks: {
                        color: textColor
                    },
                    grid: {
                        color: gridColor
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('userRoleChart'), {
        type: 'doughnut',
        data: {
            labels: ['Clients', 'Freelancers', 'Admins'],
            datasets: [{
                data: [{{ $totalClients }}, {{ $totalFreelancers }}, {{ $totalAdmins }}],
                backgroundColor: ['#a855f7', '#6366f1', '#ef4444'],
                borderColor: '#020617'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: textColor
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('projectStatusChart'), {
        type: 'bar',
        data: {
            labels: ['Pending', 'Ongoing', 'Completed'],
            datasets: [{
                label: 'Projects',
                data: [{{ $pendingProjects }}, {{ $activeProjects }}, {{ $completedProjects }}],
                backgroundColor: ['#eab308', '#6366f1', '#22c55e'],
                borderRadius: 12
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: {
                        color: textColor
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: textColor
                    },
                    grid: {
                        color: gridColor
                    }
                },
                y: {
                    ticks: {
                        color: textColor
                    },
                    grid: {
                        color: gridColor
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('complaintStatusChart'), {
        type: 'bar',
        data: {
            labels: ['Open', 'Reviewing', 'Resolved'],
            datasets: [{
                label: 'Complaints',
                data: [{{ $openComplaints }}, {{ $reviewingComplaints }}, {{ $resolvedComplaints }}],
                backgroundColor: ['#eab308', '#6366f1', '#22c55e'],
                borderRadius: 12
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: {
                        color: textColor
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: textColor
                    },
                    grid: {
                        color: gridColor
                    }
                },
                y: {
                    ticks: {
                        color: textColor
                    },
                    grid: {
                        color: gridColor
                    }
                }
            }
        }
    });
</script>

@include('layouts.dashboard-end')