@include('layouts.dashboard-start', ['title' => 'Manage Users'])

@php
    $totalUsers = \App\Models\User::count();
    $totalAdmins = \App\Models\User::where('role', 'admin')->count();
    $totalClients = \App\Models\User::where('role', 'client')->count();
    $totalFreelancers = \App\Models\User::where('role', 'freelancer')->count();
    $blockedUsers = \App\Models\User::where('status', 'blocked')->count();
@endphp

<div class="max-w-7xl mx-auto space-y-8">

    <div class="bg-gradient-to-br from-indigo-600/30 to-purple-600/10 border border-indigo-400/20 rounded-3xl p-6 md:p-10 shadow-xl">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <h1 class="text-4xl md:text-5xl font-black">
                    Manage Users
                </h1>

                <p class="text-slate-300 mt-4 max-w-2xl leading-8">
                    Search users, manage roles, control account status and monitor the platform.
                </p>
            </div>

            <a href="/admin/dashboard"
               class="bg-indigo-600 hover:bg-indigo-700 px-6 py-4 rounded-2xl font-bold text-center">
                Admin Dashboard
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-600 border border-green-500 rounded-2xl p-5 shadow-xl">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-600 border border-red-500 rounded-2xl p-5 shadow-xl">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl">
            <p class="text-slate-400 text-sm">Total Users</p>
            <h2 class="text-4xl font-black mt-2">{{ $totalUsers }}</h2>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl">
            <p class="text-slate-400 text-sm">Admins</p>
            <h2 class="text-4xl font-black mt-2 text-red-400">{{ $totalAdmins }}</h2>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl">
            <p class="text-slate-400 text-sm">Clients</p>
            <h2 class="text-4xl font-black mt-2 text-purple-400">{{ $totalClients }}</h2>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl">
            <p class="text-slate-400 text-sm">Freelancers</p>
            <h2 class="text-4xl font-black mt-2 text-indigo-400">{{ $totalFreelancers }}</h2>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 shadow-xl">
            <p class="text-slate-400 text-sm">Blocked</p>
            <h2 class="text-4xl font-black mt-2 text-yellow-400">{{ $blockedUsers }}</h2>
        </div>
    </div>

    <form method="GET"
          action="/admin/users"
          class="bg-slate-900 border border-white/10 rounded-3xl p-5 md:p-6 shadow-xl">

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">

            <div class="md:col-span-5">
                <label class="block text-sm text-slate-400 mb-2">
                    Search
                </label>

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search name, email or role..."
                       class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">
            </div>

            <div class="md:col-span-3">
                <label class="block text-sm text-slate-400 mb-2">
                    Role
                </label>

                <select name="role"
                        class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">
                    <option value="">All Roles</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="client" {{ request('role') === 'client' ? 'selected' : '' }}>Client</option>
                    <option value="freelancer" {{ request('role') === 'freelancer' ? 'selected' : '' }}>Freelancer</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm text-slate-400 mb-2">
                    Status
                </label>

                <select name="status"
                        class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">
                    <option value="">Any</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="busy" {{ request('status') === 'busy' ? 'selected' : '' }}>Busy</option>
                    <option value="offline" {{ request('status') === 'offline' ? 'selected' : '' }}>Offline</option>
                    <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>Blocked</option>
                </select>
            </div>

            <div class="md:col-span-2 flex items-end">
                <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 px-5 py-3 rounded-xl font-semibold">
                    Filter
                </button>
            </div>

        </div>

        <div class="mt-4">
            <a href="/admin/users"
               class="inline-block bg-slate-800 hover:bg-slate-700 px-4 py-2 rounded-xl text-sm font-semibold">
                Reset Filters
            </a>
        </div>

    </form>

    <div class="bg-slate-900 border border-white/10 rounded-3xl shadow-xl overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-left min-w-[1000px]">

                <thead class="bg-slate-950 text-slate-300">
                    <tr>
                        <th class="p-4">User</th>
                        <th class="p-4">Role</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Joined</th>
                        <th class="p-4">Change Role</th>
                        <th class="p-4">Change Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)

                        @php
                            $initial = strtoupper(substr($user->name ?? 'U', 0, 1));

                            $roleClasses = match($user->role) {
                                'admin' => 'bg-red-500/20 text-red-300',
                                'client' => 'bg-purple-500/20 text-purple-300',
                                'freelancer' => 'bg-indigo-500/20 text-indigo-300',
                                default => 'bg-slate-500/20 text-slate-300',
                            };

                            $statusClasses = match($user->status) {
                                'active' => 'bg-green-500/20 text-green-300',
                                'busy' => 'bg-yellow-500/20 text-yellow-300',
                                'blocked' => 'bg-red-500/20 text-red-300',
                                default => 'bg-slate-500/20 text-slate-300',
                            };
                        @endphp

                        <tr class="border-t border-white/10">

                            <td class="p-4">
                                <div class="flex items-center gap-4">

                                    @if($user->profile_image)
                                        <img src="{{ $user->profile_image_url }}"
                                             class="w-12 h-12 rounded-2xl object-cover border border-white/10"
                                             alt="{{ $user->name }}">
                                    @else
                                        <div class="w-12 h-12 rounded-2xl bg-indigo-600 flex items-center justify-center font-bold">
                                            {{ $initial }}
                                        </div>
                                    @endif

                                    <div>
                                        <h3 class="font-bold">
                                            {{ $user->name }}
                                        </h3>

                                        <p class="text-slate-400 text-sm">
                                            {{ $user->email }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold capitalize {{ $roleClasses }}">
                                    {{ $user->role }}
                                </span>
                            </td>

                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold capitalize {{ $statusClasses }}">
                                    {{ $user->status ?? 'offline' }}
                                </span>
                            </td>

                            <td class="p-4 text-slate-400">
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                            <td class="p-4">
                                <form method="POST"
                                      action="/admin/users/{{ $user->id }}/role"
                                      class="flex gap-2">
                                    @csrf

                                    <select name="role"
                                            class="bg-slate-950 border border-white/10 rounded-xl px-3 py-2 text-white text-sm">
                                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="client" {{ $user->role === 'client' ? 'selected' : '' }}>Client</option>
                                        <option value="freelancer" {{ $user->role === 'freelancer' ? 'selected' : '' }}>Freelancer</option>
                                    </select>

                                    <button type="submit"
                                            class="bg-indigo-600 hover:bg-indigo-700 px-3 py-2 rounded-xl text-sm font-semibold">
                                        Save
                                    </button>
                                </form>
                            </td>

                            <td class="p-4">
                                <form method="POST"
                                      action="/admin/users/{{ $user->id }}/status"
                                      class="flex gap-2">
                                    @csrf

                                    <select name="status"
                                            class="bg-slate-950 border border-white/10 rounded-xl px-3 py-2 text-white text-sm">
                                        <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="busy" {{ $user->status === 'busy' ? 'selected' : '' }}>Busy</option>
                                        <option value="offline" {{ $user->status === 'offline' ? 'selected' : '' }}>Offline</option>
                                        <option value="blocked" {{ $user->status === 'blocked' ? 'selected' : '' }}>Blocked</option>
                                    </select>

                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 px-3 py-2 rounded-xl text-sm font-semibold">
                                        Update
                                    </button>
                                </form>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="p-12 text-center text-slate-400">
                                No users found for this filter.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    <div>
        {{ $users->links() }}
    </div>

</div>

@include('layouts.dashboard-end')