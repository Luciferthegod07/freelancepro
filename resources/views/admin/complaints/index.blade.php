@include('layouts.dashboard-start', ['title' => 'Admin Complaints'])

<div class="max-w-7xl mx-auto space-y-8">

    <div>
        <h1 class="text-4xl font-bold">
            Complaint Management
        </h1>

        <p class="text-slate-400 mt-2">
            Review private complaints submitted by clients and freelancers.
        </p>
    </div>

    @if(session('success'))
        <div class="bg-green-600 border border-green-500 rounded-2xl p-5 shadow-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div class="bg-slate-900 border border-white/10 rounded-3xl p-6">
            <p class="text-slate-400">Total</p>
            <h2 class="text-4xl font-bold mt-2">{{ $complaints->count() }}</h2>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-6">
            <p class="text-slate-400">Open</p>
            <h2 class="text-4xl font-bold mt-2 text-yellow-400">{{ $complaints->where('status', 'open')->count() }}</h2>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-6">
            <p class="text-slate-400">Reviewing</p>
            <h2 class="text-4xl font-bold mt-2 text-indigo-400">{{ $complaints->where('status', 'reviewing')->count() }}</h2>
        </div>

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-6">
            <p class="text-slate-400">Resolved</p>
            <h2 class="text-4xl font-bold mt-2 text-green-400">{{ $complaints->where('status', 'resolved')->count() }}</h2>
        </div>
    </div>

    <div class="bg-slate-900 border border-white/10 rounded-3xl overflow-hidden shadow-xl">

        <table class="w-full text-left">
            <thead class="bg-slate-950 text-slate-300">
                <tr>
                    <th class="p-4">Subject</th>
                    <th class="p-4">Submitted By</th>
                    <th class="p-4">Against</th>
                    <th class="p-4">Category</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($complaints as $complaint)

                    @php
                        $statusClasses = match($complaint->status) {
                            'open' => 'bg-yellow-500/20 text-yellow-300',
                            'reviewing' => 'bg-indigo-500/20 text-indigo-300',
                            'resolved' => 'bg-green-500/20 text-green-300',
                            default => 'bg-slate-500/20 text-slate-300',
                        };
                    @endphp

                    <tr class="border-t border-white/10">
                        <td class="p-4 font-semibold">
                            {{ $complaint->subject }}
                        </td>

                        <td class="p-4 text-slate-300">
                            {{ $complaint->user->name ?? 'Unknown' }}
                        </td>

                        <td class="p-4 text-slate-300">
                            {{ $complaint->againstUser->name ?? '-' }}
                        </td>

                        <td class="p-4 text-slate-300">
                            {{ $complaint->category }}
                        </td>

                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClasses }}">
                                {{ ucfirst($complaint->status) }}
                            </span>
                        </td>

                        <td class="p-4 text-slate-400">
                            {{ $complaint->created_at->format('d M Y') }}
                        </td>

                        <td class="p-4">
                            <a href="/admin/complaints/{{ $complaint->id }}"
                               class="bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-xl text-sm font-semibold">
                                Review
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="p-10 text-center text-slate-400">
                            No complaints submitted yet.
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>

    </div>

</div>

@include('layouts.dashboard-end')