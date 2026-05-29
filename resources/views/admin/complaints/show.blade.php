@include('layouts.dashboard-start', ['title' => 'Complaint Details'])

@php
    $statusClasses = match($complaint->status) {
        'open' => 'bg-yellow-500/20 text-yellow-300',
        'reviewing' => 'bg-indigo-500/20 text-indigo-300',
        'resolved' => 'bg-green-500/20 text-green-300',
        default => 'bg-slate-500/20 text-slate-300',
    };
@endphp

<div class="max-w-6xl mx-auto space-y-8">

    @if(session('success'))
        <div class="bg-green-600 border border-green-500 rounded-2xl p-5 shadow-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

        <div>
            <h1 class="text-4xl font-bold">
                Complaint Details
            </h1>

            <p class="text-slate-400 mt-2">
                Review complaint and update support status.
            </p>
        </div>

        <a href="/admin/complaints"
           class="bg-slate-800 hover:bg-slate-700 px-6 py-3 rounded-2xl font-bold">
            Back to Complaints
        </a>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 space-y-8">

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 shadow-xl">

                <div class="flex flex-wrap items-center gap-3 mb-5">
                    <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $statusClasses }}">
                        {{ ucfirst($complaint->status) }}
                    </span>

                    <span class="text-slate-500 text-sm">
                        {{ $complaint->created_at->format('d M Y • h:i A') }}
                    </span>
                </div>

                <h2 class="text-3xl font-bold">
                    {{ $complaint->subject }}
                </h2>

                <p class="text-indigo-400 mt-3">
                    {{ $complaint->category }}
                </p>

                <div class="mt-6 bg-slate-950 border border-white/10 rounded-2xl p-6">
                    <p class="text-slate-300 leading-8 whitespace-pre-line">
                        {{ $complaint->message }}
                    </p>
                </div>

            </div>

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 shadow-xl">

                <h2 class="text-2xl font-bold mb-6">
                    Admin Response
                </h2>

                <form method="POST"
                      action="/admin/complaints/{{ $complaint->id }}/update"
                      class="space-y-6">
                    @csrf

                    <div>
                        <label class="block mb-2 text-slate-300">
                            Status
                        </label>

                        <select name="status"
                                required
                                class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">

                            <option value="open" {{ $complaint->status === 'open' ? 'selected' : '' }}>
                                Open
                            </option>

                            <option value="reviewing" {{ $complaint->status === 'reviewing' ? 'selected' : '' }}>
                                Reviewing
                            </option>

                            <option value="resolved" {{ $complaint->status === 'resolved' ? 'selected' : '' }}>
                                Resolved
                            </option>

                            <option value="closed" {{ $complaint->status === 'closed' ? 'selected' : '' }}>
                                Closed
                            </option>

                        </select>
                    </div>

                    <div>
                        <label class="block mb-2 text-slate-300">
                            Reply to User
                        </label>

                        <textarea name="admin_reply"
                                  rows="7"
                                  placeholder="Write admin response..."
                                  class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">{{ old('admin_reply', $complaint->admin_reply) }}</textarea>
                    </div>

                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 px-8 py-4 rounded-2xl font-bold shadow-xl">
                        Update Complaint
                    </button>

                </form>

            </div>

        </div>

        <div class="space-y-8">

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <h3 class="text-2xl font-bold mb-5">
                    Submitted By
                </h3>

                <p class="font-bold">
                    {{ $complaint->user->name ?? 'Unknown' }}
                </p>

                <p class="text-slate-400 mt-1">
                    {{ $complaint->user->email ?? '-' }}
                </p>

                <p class="text-indigo-400 capitalize mt-2">
                    {{ $complaint->user->role ?? '-' }}
                </p>

            </div>

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <h3 class="text-2xl font-bold mb-5">
                    Against User
                </h3>

                @if($complaint->againstUser)

                    <p class="font-bold">
                        {{ $complaint->againstUser->name }}
                    </p>

                    <p class="text-slate-400 mt-1">
                        {{ $complaint->againstUser->email }}
                    </p>

                    <p class="text-red-400 capitalize mt-2">
                        {{ $complaint->againstUser->role }}
                    </p>

                @else

                    <p class="text-slate-400">
                        No specific user selected.
                    </p>

                @endif

            </div>

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <h3 class="text-2xl font-bold mb-5">
                    Support Notes
                </h3>

                <p class="text-slate-400 leading-7">
                    Updating this complaint will notify the user automatically.
                </p>

            </div>

        </div>

    </div>

</div>

@include('layouts.dashboard-end')