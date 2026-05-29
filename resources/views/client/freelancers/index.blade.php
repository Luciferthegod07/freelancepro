@include('layouts.dashboard-start', ['title' => 'Find Freelancers'])

<div class="max-w-7xl mx-auto space-y-8">

    <div class="bg-gradient-to-br from-indigo-600/30 to-purple-600/10 border border-indigo-400/20 rounded-3xl p-6 md:p-10 shadow-xl overflow-hidden relative">

        <div class="absolute -right-20 -top-20 w-64 h-64 bg-indigo-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-purple-500/20 rounded-full blur-3xl"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">

            <div>
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/10 px-4 py-2 rounded-full text-sm text-indigo-200 mb-5">
                    <span class="w-2 h-2 rounded-full bg-green-400"></span>
                    Marketplace
                </div>

                <h1 class="text-4xl md:text-5xl font-black">
                    Find the right freelancer
                </h1>

                <p class="text-slate-300 mt-4 max-w-2xl leading-8">
                    Search skilled freelancers by name, category, skills, service, price and availability.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-3 w-full lg:w-auto">

                <div class="bg-slate-950/70 border border-white/10 rounded-2xl p-4 text-center">
                    <h3 class="text-3xl font-black">
                        {{ $freelancers->count() }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Results
                    </p>
                </div>

                <div class="bg-slate-950/70 border border-white/10 rounded-2xl p-4 text-center">
                    <h3 class="text-3xl font-black text-green-400">
                        {{ $freelancers->where('status', 'active')->count() }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Active
                    </p>
                </div>

                <div class="bg-slate-950/70 border border-white/10 rounded-2xl p-4 text-center">
                    <h3 class="text-3xl font-black text-yellow-400">
                        {{ number_format($freelancers->avg('average_rating') ?? 0, 1) }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Avg Rating
                    </p>
                </div>

            </div>

        </div>

    </div>

   <form method="GET"
      action="/client/freelancers"
      class="bg-slate-900 border border-white/10 rounded-3xl p-5 md:p-6 shadow-xl">

    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">

        <div class="md:col-span-4">
            <label class="block text-sm text-slate-400 mb-2">
                Search
            </label>

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Laravel, logo design, AI developer..."
                   class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm text-slate-400 mb-2">
                Category
            </label>

            <select name="category"
                    class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">

                <option value="">All</option>

                @foreach([
                    'Web Development',
                    'Graphic Design',
                    'UI/UX Design',
                    'Video Editing',
                    'Content Writing',
                    'Marketing',
                    'Mobile App Development',
                    'AI Development',
                    'Cyber Security'
                ] as $category)

                    <option value="{{ $category }}"
                        {{ request('category') == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>

                @endforeach

            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm text-slate-400 mb-2">
                Status
            </label>

            <select name="status"
                    class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">
                <option value="">Any</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="busy" {{ request('status') == 'busy' ? 'selected' : '' }}>Busy</option>
                <option value="offline" {{ request('status') == 'offline' ? 'selected' : '' }}>Offline</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm text-slate-400 mb-2">
                Sort By
            </label>

            <select name="sort"
                    class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">

                <option value="">Default</option>

                <option value="rating"
                    {{ request('sort') == 'rating' ? 'selected' : '' }}>
                    Top Rated
                </option>

                <option value="low_price"
                    {{ request('sort') == 'low_price' ? 'selected' : '' }}>
                    Lowest Price
                </option>

                <option value="high_price"
                    {{ request('sort') == 'high_price' ? 'selected' : '' }}>
                    Highest Price
                </option>

                <option value="newest"
                    {{ request('sort') == 'newest' ? 'selected' : '' }}>
                    Newest
                </option>

                <option value="active_first"
                    {{ request('sort') == 'active_first' ? 'selected' : '' }}>
                    Active First
                </option>

            </select>
        </div>

        <div class="md:col-span-2 flex items-end gap-3">

            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 px-5 py-3 rounded-xl font-semibold transition">
                Search
            </button>

        </div>

    </div>

    <div class="mt-5 flex flex-wrap gap-3">

        <a href="/client/freelancers"
           class="bg-slate-800 hover:bg-slate-700 px-4 py-2 rounded-xl text-sm font-semibold transition">
            Reset Filters
        </a>

        <a href="/client/saved-freelancers"
           class="bg-pink-600/20 hover:bg-pink-600/30 text-pink-300 px-4 py-2 rounded-xl text-sm font-semibold transition">
            Saved Freelancers
        </a>

        <a href="/client/requests/create"
           class="bg-purple-600/20 hover:bg-purple-600/30 text-purple-300 px-4 py-2 rounded-xl text-sm font-semibold transition">
            Post Work Request
        </a>

        <div class="flex flex-wrap gap-2 ml-auto">

            <span class="bg-indigo-600/20 text-indigo-300 px-3 py-2 rounded-xl text-xs font-bold">
                Smart Search
            </span>

            <span class="bg-green-600/20 text-green-300 px-3 py-2 rounded-xl text-xs font-bold">
                Live Status
            </span>

            <span class="bg-yellow-600/20 text-yellow-300 px-3 py-2 rounded-xl text-xs font-bold">
                Top Rated
            </span>

        </div>

    </div>

</form>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        @forelse($freelancers as $freelancer)

            @php
                $statusColor = $freelancer->status === 'active'
                    ? 'bg-green-400'
                    : ($freelancer->status === 'busy' ? 'bg-yellow-400' : 'bg-gray-400');

                $statusText = ucfirst($freelancer->status ?? 'offline');

                $rating = number_format($freelancer->average_rating ?? 0, 1);

                $reviews = $freelancer->total_reviews ?? 0;

                $skills = $freelancer->skills
                    ? array_slice(array_filter(array_map('trim', explode(',', $freelancer->skills))), 0, 4)
                    : [];

                $portfolioCount = \App\Models\Portfolio::where('user_id', $freelancer->id)->count();
            @endphp

            <div class="group bg-slate-900 border border-white/10 rounded-3xl overflow-hidden shadow-xl hover:-translate-y-2 hover:border-indigo-500/50 transition duration-300">

                <div class="relative bg-gradient-to-br from-indigo-600/30 to-purple-600/10 p-6">

                    <div class="absolute right-5 top-5 flex items-center gap-2 bg-slate-950/70 border border-white/10 px-3 py-2 rounded-full text-xs capitalize">
                        <span class="w-2.5 h-2.5 rounded-full {{ $statusColor }}"></span>
                        {{ $statusText }}
                    </div>

                    <div class="flex items-center gap-4 pr-24">

                        <img src="{{ $freelancer->profile_image_url }}"
                             alt="{{ $freelancer->name }}"
                             class="w-20 h-20 rounded-full object-cover border-4 border-white/20 shadow-xl">

                        <div class="min-w-0">
                            <h2 class="text-2xl font-bold truncate">
                                {{ $freelancer->name }}
                            </h2>

                            <p class="text-indigo-200 text-sm mt-1 truncate">
                                {{ $freelancer->freelancer_category ?? 'General Freelancer' }}
                            </p>
                        </div>

                    </div>

                </div>

                <div class="p-6 space-y-5">

                    <div>
                        <h3 class="text-xl font-bold leading-7">
                            {{ $freelancer->service_title ?? 'Professional Freelancer' }}
                        </h3>

                        <p class="text-slate-400 mt-3 leading-7 line-clamp-3">
                            {{ $freelancer->service_description ?? $freelancer->bio ?? 'No service description added yet.' }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">

                        @forelse($skills as $skill)

                            <span class="bg-slate-950 border border-white/10 px-3 py-2 rounded-xl text-xs text-slate-300">
                                {{ $skill }}
                            </span>

                        @empty

                            <span class="bg-slate-950 border border-white/10 px-3 py-2 rounded-xl text-xs text-slate-400">
                                Skills not added
                            </span>

                        @endforelse

                    </div>

                    <div class="grid grid-cols-3 gap-3">

                        <div class="bg-slate-950 border border-white/10 rounded-2xl p-3">
                            <p class="text-slate-500 text-xs">
                                From
                            </p>

                            <p class="font-bold mt-1">
                                ₹{{ number_format($freelancer->starting_price ?? 0, 0) }}
                            </p>
                        </div>

                        <div class="bg-slate-950 border border-white/10 rounded-2xl p-3">
                            <p class="text-slate-500 text-xs">
                                Rating
                            </p>

                            <p class="font-bold mt-1 text-yellow-400">
                                ⭐ {{ $rating }}
                            </p>
                        </div>

                        <div class="bg-slate-950 border border-white/10 rounded-2xl p-3">
                            <p class="text-slate-500 text-xs">
                                Work
                            </p>

                            <p class="font-bold mt-1">
                                {{ $portfolioCount }}
                            </p>
                        </div>

                    </div>

                    <div class="flex items-center justify-between gap-3 pt-2">

                        <div>
                            <p class="text-slate-500 text-xs">
                                Reviews
                            </p>

                            <p class="text-sm text-slate-300">
                                {{ $reviews }} client reviews
                            </p>
                        </div>

                        <a href="/client/freelancers/{{ $freelancer->id }}"
                           class="bg-indigo-600 hover:bg-indigo-700 px-5 py-3 rounded-xl font-semibold transition">
                            View Profile
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="md:col-span-2 xl:col-span-3 bg-slate-900 border border-white/10 rounded-3xl p-12 text-center">

                <div class="w-24 h-24 rounded-full bg-indigo-600/10 flex items-center justify-center mx-auto mb-6 text-4xl">
                    🔎
                </div>

                <h2 class="text-3xl font-bold mb-4">
                    No Freelancers Found
                </h2>

                <p class="text-slate-400 max-w-xl mx-auto mb-8">
                    Try changing your search keyword, category or status filter.
                </p>

                <a href="/client/freelancers"
                   class="inline-block bg-indigo-600 hover:bg-indigo-700 px-8 py-4 rounded-2xl font-bold">
                    Reset Search
                </a>

            </div>

        @endforelse

    </div>

</div>

@include('layouts.dashboard-end')