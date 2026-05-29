@include('layouts.dashboard-start', ['title' => 'Platform Activity'])

<div class="max-w-6xl mx-auto space-y-8">

    <div class="bg-gradient-to-br from-indigo-600/30 to-purple-600/10 border border-indigo-400/20 rounded-3xl p-6 md:p-10 shadow-xl">
        <h1 class="text-4xl md:text-5xl font-black">
            Platform Activity
        </h1>

        <p class="text-slate-300 mt-4 max-w-2xl leading-8">
            Admin-wide activity monitoring for users, projects, invoices, complaints, reviews and messages.
        </p>
    </div>

    <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

        <div class="space-y-6">

            @forelse($activities as $activity)

                <div class="relative pl-12">

                    <div class="absolute left-0 top-1 w-9 h-9 rounded-2xl flex items-center justify-center
                        {{ $activity->color ?? 'bg-indigo-600' }}">
                        {{ $activity->icon ?? '•' }}
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">

                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">

                            <div>
                                <h3 class="text-xl font-bold">
                                    {{ $activity->action }}
                                </h3>

                                <p class="text-slate-400 mt-2 leading-7">
                                    {{ $activity->description }}
                                </p>

                                <div class="flex flex-wrap gap-3 mt-3 text-xs">

                                    @if($activity->user)
                                        <span class="bg-indigo-600/20 text-indigo-300 px-3 py-1 rounded-full">
                                            {{ $activity->user->name }}
                                        </span>
                                    @endif

                                    @if($activity->type)
                                        <span class="bg-slate-800 text-slate-300 px-3 py-1 rounded-full">
                                            {{ ucfirst($activity->type) }}
                                        </span>
                                    @endif

                                </div>
                            </div>

                            <div class="text-slate-500 text-sm shrink-0">
                                {{ $activity->created_at->diffForHumans() }}
                            </div>

                        </div>

                        @if($activity->url)
                            <a href="{{ $activity->url }}"
                               class="inline-block mt-4 text-indigo-400 hover:underline font-semibold">
                                Open Details
                            </a>
                        @endif

                    </div>

                </div>

            @empty

                <div class="text-center p-12">

                    <div class="text-6xl mb-5">
                        📜
                    </div>

                    <h2 class="text-3xl font-bold">
                        No Platform Activity Yet
                    </h2>

                    <p class="text-slate-400 mt-3">
                        Activity logs will appear here as users interact with the platform.
                    </p>

                </div>

            @endforelse

        </div>

        <div class="mt-8">
            {{ $activities->links() }}
        </div>

    </div>

</div>

@include('layouts.dashboard-end')