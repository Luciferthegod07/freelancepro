@include('layouts.dashboard-start', ['title' => 'Project Milestones'])

@php
    $totalAmount = $milestones->sum('amount');

    $paidAmount = $milestones
        ->where('status', 'paid')
        ->sum('amount');

    $progress = $totalAmount > 0
        ? ($paidAmount / $totalAmount) * 100
        : 0;
@endphp

<div class="max-w-7xl mx-auto space-y-8">

    @if(session('success'))
        <div class="bg-green-600 text-white p-4 rounded-2xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 shadow-xl">

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

            <div>
                <h1 class="text-4xl font-bold">
                    {{ $project->title }}
                </h1>

                <p class="text-slate-400 mt-3">
                    Milestone tracking and escrow workflow.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4">

                <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">
                    <p class="text-slate-400 text-sm">
                        Total Budget
                    </p>

                    <h3 class="text-2xl font-bold mt-2">
                        ₹{{ number_format($totalAmount, 2) }}
                    </h3>
                </div>

                <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">
                    <p class="text-slate-400 text-sm">
                        Released
                    </p>

                    <h3 class="text-2xl font-bold mt-2 text-green-400">
                        ₹{{ number_format($paidAmount, 2) }}
                    </h3>
                </div>

            </div>

        </div>

        <div class="mt-8">

            <div class="flex items-center justify-between mb-3">
                <span class="text-sm text-slate-400">
                    Project Progress
                </span>

                <span class="text-sm font-bold text-indigo-400">
                    {{ round($progress) }}%
                </span>
            </div>

            <div class="w-full bg-slate-950 rounded-full h-4 overflow-hidden">
                <div class="bg-indigo-600 h-full rounded-full"
                     style="width: {{ $progress }}%">
                </div>
            </div>

        </div>

    </div>

    @if(auth()->user()->role === 'client')

        <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 shadow-xl">

            <h2 class="text-3xl font-bold mb-6">
                Create New Milestone
            </h2>

            <form method="POST"
                  action="/projects/{{ $project->id }}/milestones/store"
                  class="space-y-5">
                @csrf

                <div>
                    <label class="block mb-2 text-sm text-slate-300">
                        Milestone Title
                    </label>

                    <input type="text"
                           name="title"
                           required
                           class="w-full bg-slate-950 border border-white/10 rounded-2xl px-5 py-4 focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block mb-2 text-sm text-slate-300">
                        Description
                    </label>

                    <textarea name="description"
                              rows="4"
                              class="w-full bg-slate-950 border border-white/10 rounded-2xl px-5 py-4 focus:outline-none focus:border-indigo-500"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block mb-2 text-sm text-slate-300">
                            Amount
                        </label>

                        <input type="number"
                               name="amount"
                               min="1"
                               required
                               class="w-full bg-slate-950 border border-white/10 rounded-2xl px-5 py-4 focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block mb-2 text-sm text-slate-300">
                            Deadline
                        </label>

                        <input type="date"
                               name="deadline"
                               class="w-full bg-slate-950 border border-white/10 rounded-2xl px-5 py-4 focus:outline-none focus:border-indigo-500">
                    </div>

                </div>

                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 px-8 py-4 rounded-2xl font-semibold">
                    Create Milestone
                </button>

            </form>

        </div>

    @endif

    <div class="space-y-6">

        @forelse($milestones as $milestone)

            @php
                $statusColors = [
                    'pending' => 'bg-slate-600',
                    'in_progress' => 'bg-yellow-500',
                    'submitted' => 'bg-blue-500',
                    'approved' => 'bg-purple-500',
                    'paid' => 'bg-green-500',
                ];

                $statusColor = $statusColors[$milestone->status] ?? 'bg-slate-600';
            @endphp

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 shadow-xl">

                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">

                    <div class="flex-1">

                        <div class="flex items-center gap-3 mb-4">

                            <span class="w-3 h-3 rounded-full {{ $statusColor }}"></span>

                            <span class="uppercase text-sm tracking-wide text-slate-400">
                                {{ str_replace('_', ' ', $milestone->status) }}
                            </span>

                        </div>

                        <h2 class="text-3xl font-bold">
                            {{ $milestone->title }}
                        </h2>

                        <p class="text-slate-300 mt-4 leading-8">
                            {{ $milestone->description ?? 'No description provided.' }}
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">

                            <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                                <p class="text-slate-400 text-sm">
                                    Amount
                                </p>

                                <p class="text-xl font-bold mt-1">
                                    ₹{{ number_format($milestone->amount, 2) }}
                                </p>
                            </div>

                            <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                                <p class="text-slate-400 text-sm">
                                    Deadline
                                </p>

                                <p class="text-xl font-bold mt-1">
                                    {{ $milestone->deadline
                                        ? $milestone->deadline->format('d M Y')
                                        : 'No deadline' }}
                                </p>
                            </div>

                            <div class="bg-slate-950 border border-white/10 rounded-2xl p-4">
                                <p class="text-slate-400 text-sm">
                                    Payment
                                </p>

                                <p class="text-xl font-bold mt-1 {{ $milestone->is_paid ? 'text-green-400' : 'text-yellow-400' }}">
                                    {{ $milestone->is_paid ? 'Released' : 'Pending' }}
                                </p>
                            </div>

                        </div>

                    </div>

                    <div class="flex flex-col gap-3 min-w-[220px]">

                        @if(auth()->user()->role === 'freelancer')

                            @if($milestone->status === 'pending')

                                <form method="POST"
                                      action="/milestones/{{ $milestone->id }}/start">
                                    @csrf

                                    <button type="submit"
                                            class="w-full bg-yellow-500 hover:bg-yellow-600 px-5 py-3 rounded-2xl font-semibold">
                                        Start Work
                                    </button>
                                </form>

                            @endif

                            @if($milestone->status === 'in_progress')

                                <form method="POST"
                                      action="/milestones/{{ $milestone->id }}/submit">
                                    @csrf

                                    <button type="submit"
                                            class="w-full bg-blue-600 hover:bg-blue-700 px-5 py-3 rounded-2xl font-semibold">
                                        Submit Work
                                    </button>
                                </form>

                            @endif

                        @endif

                        @if(auth()->user()->role === 'client')

                            @if($milestone->status === 'submitted')

                                <form method="POST"
                                      action="/milestones/{{ $milestone->id }}/approve">
                                    @csrf

                                    <button type="submit"
                                            class="w-full bg-purple-600 hover:bg-purple-700 px-5 py-3 rounded-2xl font-semibold">
                                        Approve Milestone
                                    </button>
                                </form>

                            @endif

                            @if($milestone->status === 'approved')

                                <form method="POST"
                                      action="/milestones/{{ $milestone->id }}/paid">
                                    @csrf

                                    <button type="submit"
                                            class="w-full bg-green-600 hover:bg-green-700 px-5 py-3 rounded-2xl font-semibold">
                                        Release Payment
                                    </button>
                                </form>

                            @endif

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-12 text-center">

                <h2 class="text-3xl font-bold mb-4">
                    No Milestones Yet
                </h2>

                <p class="text-slate-400">
                    Create milestones to manage project delivery and payments.
                </p>

            </div>

        @endforelse

    </div>

</div>

@include('layouts.dashboard-end')