@include('layouts.dashboard-start', ['title' => 'Saved Freelancers'])

<div class="max-w-7xl mx-auto space-y-8">

    <div class="flex items-center justify-between gap-4">

        <div>
            <h1 class="text-4xl font-bold">
                Saved Freelancers
            </h1>

            <p class="text-slate-400 mt-2">
                Your wishlist of bookmarked freelancers.
            </p>
        </div>

        <div class="bg-slate-900 border border-white/10 px-5 py-3 rounded-2xl">
            <span class="text-indigo-400 font-bold">
                {{ $freelancers->count() }}
            </span>

            <span class="text-slate-400 text-sm">
                Saved
            </span>
        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        @forelse($freelancers as $freelancer)

            @php
                $statusColor = $freelancer->status === 'active'
                    ? 'bg-green-500'
                    : ($freelancer->status === 'busy'
                        ? 'bg-yellow-500'
                        : 'bg-slate-500');
            @endphp

            <div class="bg-slate-900 border border-white/10 rounded-3xl overflow-hidden shadow-xl">

                <div class="p-6">

                    <div class="flex items-center justify-between gap-4 mb-4">

                        <div class="flex items-center gap-3">

                            <span class="w-3 h-3 rounded-full {{ $statusColor }}"></span>

                            <span class="text-sm text-slate-400 uppercase tracking-wide">
                                {{ ucfirst($freelancer->status ?? 'offline') }}
                            </span>

                        </div>

                        <div class="text-yellow-400 font-bold">
                            ⭐ {{ number_format($freelancer->average_rating ?? 0, 1) }}
                        </div>

                    </div>

                    <h2 class="text-2xl font-bold">
                        {{ $freelancer->name }}
                    </h2>

                    <p class="text-indigo-400 mt-2 font-semibold">
                        {{ $freelancer->service_title ?? 'Freelancer' }}
                    </p>

                    <p class="text-slate-400 mt-2">
                        {{ $freelancer->freelancer_category ?? 'General Freelancer' }}
                    </p>

                    <div class="mt-5">
                        <p class="text-slate-300 leading-7">
                            {{ \Illuminate\Support\Str::limit($freelancer->bio, 120) ?? 'No bio added yet.' }}
                        </p>
                    </div>

                    @if($freelancer->skills)
                        <div class="flex flex-wrap gap-2 mt-5">

                            @foreach(array_slice(explode(',', $freelancer->skills), 0, 4) as $skill)

                                <span class="bg-slate-950 border border-white/10 px-3 py-2 rounded-xl text-sm text-slate-300">
                                    {{ trim($skill) }}
                                </span>

                            @endforeach

                        </div>
                    @endif

                    <div class="mt-6 flex items-center justify-between gap-4">

                        <div>
                            <p class="text-slate-500 text-sm">
                                Starting From
                            </p>

                            <p class="text-2xl font-bold">
                                ₹{{ number_format($freelancer->starting_price ?? 0) }}
                            </p>
                        </div>

                        <a href="/client/freelancers/{{ $freelancer->id }}"
                           class="bg-indigo-600 hover:bg-indigo-700 px-5 py-3 rounded-xl font-semibold">
                            View Profile
                        </a>

                    </div>

                    <form method="POST"
                          action="/client/freelancers/{{ $freelancer->id }}/unsave"
                          class="mt-4">
                        @csrf

                        <button type="submit"
                                class="w-full bg-red-600 hover:bg-red-700 px-5 py-3 rounded-xl font-semibold">
                            Remove from Saved
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <div class="col-span-3 bg-slate-900 border border-white/10 rounded-3xl p-10 text-center">

                <h2 class="text-2xl font-bold mb-3">
                    No Saved Freelancers
                </h2>

                <p class="text-slate-400 mb-6">
                    Save freelancers to quickly access them later.
                </p>

                <a href="/client/freelancers"
                   class="inline-block bg-indigo-600 hover:bg-indigo-700 px-6 py-3 rounded-xl font-semibold">
                    Browse Freelancers
                </a>

            </div>

        @endforelse

    </div>

</div>

@include('layouts.dashboard-end')