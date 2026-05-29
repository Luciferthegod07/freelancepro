@include('layouts.dashboard-start', ['title' => 'Freelancer Profile'])

@php
    $statusColor = $freelancer->status === 'active'
        ? 'bg-green-500'
        : ($freelancer->status === 'busy' ? 'bg-yellow-500' : 'bg-slate-500');

    $statusLabel = ucfirst($freelancer->status ?? 'offline');

    $portfolios = \App\Models\Portfolio::where('user_id', $freelancer->id)
        ->latest()
        ->get();

    $skills = $freelancer->skills
        ? array_filter(array_map('trim', explode(',', $freelancer->skills)))
        : [];

    $reviews = \App\Models\Review::where('freelancer_user_id', $freelancer->id)
        ->latest()
        ->get();

    $ratingDistribution = [
        5 => $reviews->where('rating', 5)->count(),
        4 => $reviews->where('rating', 4)->count(),
        3 => $reviews->where('rating', 3)->count(),
        2 => $reviews->where('rating', 2)->count(),
        1 => $reviews->where('rating', 1)->count(),
    ];

    $totalReviews = $reviews->count();
@endphp

<div class="max-w-7xl mx-auto space-y-8">

    @if(session('success'))
        <div class="bg-green-600 border border-green-500 p-4 rounded-2xl shadow-xl">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-600 border border-red-500 p-4 rounded-2xl shadow-xl">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-gradient-to-br from-indigo-600/30 to-purple-600/10 border border-indigo-400/20 rounded-3xl p-6 md:p-10 shadow-xl overflow-hidden relative">

        <div class="absolute -right-20 -top-20 w-72 h-72 bg-indigo-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 -bottom-20 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">

            <div class="flex flex-col md:flex-row md:items-center gap-6">

                <div class="relative">

                    <img src="{{ $freelancer->profile_image_url }}"
                         alt="{{ $freelancer->name }}"
                         class="w-36 h-36 rounded-3xl object-cover border-4 border-indigo-500 shadow-2xl">

                    <span class="absolute bottom-2 right-2 w-5 h-5 rounded-full border-2 border-slate-900 {{ $statusColor }}"></span>

                </div>

                <div>

                    <div class="flex flex-wrap items-center gap-3 mb-4">

                        <span class="px-4 py-2 rounded-full bg-white/10 border border-white/10 text-sm text-slate-200">
                            {{ $statusLabel }}
                        </span>

                        <span class="px-4 py-2 rounded-full bg-indigo-600/20 text-indigo-300 text-sm font-semibold">
                            {{ $freelancer->freelancer_category ?? 'Freelancer' }}
                        </span>

                        @if(($freelancer->average_rating ?? 0) >= 4.5)
                            <span class="px-4 py-2 rounded-full bg-yellow-500/20 text-yellow-300 text-sm font-semibold">
                                Top Rated
                            </span>
                        @endif

                    </div>

                    <h1 class="text-4xl md:text-5xl font-black">
                        {{ $freelancer->name }}
                    </h1>

                    <p class="text-indigo-300 mt-3 text-xl font-semibold">
                        {{ $freelancer->service_title ?? 'Professional Freelancer' }}
                    </p>

                    <div class="flex flex-wrap items-center gap-5 mt-5">

                        <div class="flex items-center gap-2">
                            <span class="text-yellow-400 text-xl">★</span>

                            <span class="font-bold text-xl">
                                {{ number_format($freelancer->average_rating ?? 0, 1) }}
                            </span>

                            <span class="text-slate-400">
                                ({{ $freelancer->total_reviews ?? 0 }} reviews)
                            </span>
                        </div>

                        <div class="text-slate-400">
                            {{ $freelancer->experience ?? 'Experience not added' }}
                        </div>

                    </div>

                    <div class="flex flex-wrap gap-3 mt-6">

                        @if($freelancer->instagram_url)
                            <a href="{{ $freelancer->instagram_url }}"
                               target="_blank"
                               class="bg-pink-600/20 text-pink-300 px-4 py-2 rounded-xl hover:bg-pink-600/30 transition">
                                Instagram
                            </a>
                        @endif

                        @if($freelancer->linkedin_url)
                            <a href="{{ $freelancer->linkedin_url }}"
                               target="_blank"
                               class="bg-blue-600/20 text-blue-300 px-4 py-2 rounded-xl hover:bg-blue-600/30 transition">
                                LinkedIn
                            </a>
                        @endif

                        @if($freelancer->github_url)
                            <a href="{{ $freelancer->github_url }}"
                               target="_blank"
                               class="bg-slate-700 text-slate-200 px-4 py-2 rounded-xl hover:bg-slate-600 transition">
                                GitHub
                            </a>
                        @endif

                        @if($freelancer->website_url)
                            <a href="{{ $freelancer->website_url }}"
                               target="_blank"
                               class="bg-indigo-600/20 text-indigo-300 px-4 py-2 rounded-xl hover:bg-indigo-600/30 transition">
                                Portfolio Website
                            </a>
                        @endif

                    </div>

                </div>

            </div>

            <div class="grid grid-cols-2 gap-4 min-w-full lg:min-w-[360px]">

                <div class="bg-slate-950/80 border border-white/10 rounded-2xl p-5">
                    <p class="text-slate-400 text-sm">
                        Starting From
                    </p>

                    <p class="text-3xl font-black mt-2">
                        ₹{{ number_format($freelancer->starting_price ?? 0, 2) }}
                    </p>
                </div>

                <div class="bg-slate-950/80 border border-white/10 rounded-2xl p-5">
                    <p class="text-slate-400 text-sm">
                        Hourly Rate
                    </p>

                    <p class="text-3xl font-black mt-2">
                        ₹{{ number_format($freelancer->hourly_rate ?? 0, 2) }}
                    </p>
                </div>

                <div class="bg-slate-950/80 border border-white/10 rounded-2xl p-5">
                    <p class="text-slate-400 text-sm">
                        Portfolio Items
                    </p>

                    <p class="text-3xl font-black mt-2 text-indigo-400">
                        {{ $portfolios->count() }}
                    </p>
                </div>

                <div class="bg-slate-950/80 border border-white/10 rounded-2xl p-5">
                    <p class="text-slate-400 text-sm">
                        Reviews
                    </p>

                    <p class="text-3xl font-black mt-2 text-yellow-400">
                        {{ $totalReviews }}
                    </p>
                </div>

            </div>

        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 space-y-8">

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 md:p-8 shadow-xl">

                <h2 class="text-3xl font-bold mb-5">
                    About Freelancer
                </h2>

                <p class="text-slate-300 leading-8 text-lg">
                    {{ $freelancer->bio ?? 'No bio added yet.' }}
                </p>

            </div>

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 md:p-8 shadow-xl">

                <h2 class="text-3xl font-bold mb-5">
                    Service Description
                </h2>

                <p class="text-slate-300 leading-8 text-lg">
                    {{ $freelancer->service_description ?? 'No service description added yet.' }}
                </p>

            </div>

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 md:p-8 shadow-xl">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-8">

                    <div>
                        <h2 class="text-3xl font-bold">
                            Portfolio Showcase
                        </h2>

                        <p class="text-slate-400 mt-2">
                            Real client work, designs, screenshots, videos and PDFs.
                        </p>
                    </div>

                    <span class="bg-indigo-600/20 text-indigo-300 px-5 py-3 rounded-2xl font-semibold">
                        {{ $portfolios->count() }} Portfolio Items
                    </span>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    @forelse($portfolios as $portfolio)

                        @php
                            $fileUrl = $portfolio->file
                                ? asset('storage/' . $portfolio->file)
                                : null;

                            $extension = $portfolio->file
                                ? strtolower(pathinfo($portfolio->file, PATHINFO_EXTENSION))
                                : null;
                        @endphp

                        <div class="bg-slate-950 border border-white/10 rounded-3xl overflow-hidden shadow-xl hover:-translate-y-1 transition duration-300">

                            @if($fileUrl)

                                @if(in_array($extension, ['jpg', 'jpeg', 'png', 'webp']))

                                    <img src="{{ $fileUrl }}"
                                         alt="{{ $portfolio->title }}"
                                         class="w-full h-60 object-cover">

                                @elseif(in_array($extension, ['mp4', 'webm', 'mov']))

                                    <video controls class="w-full h-60 object-cover bg-black">
                                        <source src="{{ $fileUrl }}">
                                    </video>

                                @else

                                    <div class="h-60 flex flex-col items-center justify-center bg-slate-900 text-center p-6">

                                        <div class="text-6xl mb-4">
                                            📄
                                        </div>

                                        <a href="{{ $fileUrl }}"
                                           target="_blank"
                                           class="bg-indigo-600 hover:bg-indigo-700 px-5 py-3 rounded-xl font-semibold">
                                            Open File
                                        </a>

                                    </div>

                                @endif

                            @endif

                            <div class="p-6">

                                <h3 class="text-2xl font-bold">
                                    {{ $portfolio->title }}
                                </h3>

                                <p class="text-slate-400 mt-4 leading-7">
                                    {{ $portfolio->description ?? 'No description added.' }}
                                </p>

                                @if($portfolio->project_url)

                                    <a href="{{ $portfolio->project_url }}"
                                       target="_blank"
                                       class="inline-flex items-center gap-2 mt-5 text-indigo-400 hover:text-indigo-300 font-semibold">
                                        Visit Project →
                                    </a>

                                @endif

                            </div>

                        </div>

                    @empty

                        <div class="md:col-span-2 bg-slate-950 border border-white/10 rounded-3xl p-10 text-center">

                            <div class="text-6xl mb-5">
                                🎨
                            </div>

                            <h3 class="text-2xl font-bold">
                                No Portfolio Yet
                            </h3>

                            <p class="text-slate-400 mt-3">
                                Portfolio items will appear here once uploaded.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 md:p-8 shadow-xl">

                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-8 mb-8">

                    <div>
                        <h2 class="text-3xl font-bold">
                            Client Reviews
                        </h2>

                        <p class="text-slate-400 mt-2">
                            Real feedback from completed projects.
                        </p>
                    </div>

                    <div class="bg-slate-950 border border-white/10 rounded-3xl p-6 min-w-[280px]">

                        <div class="text-center mb-5">

                            <div class="text-5xl font-black text-yellow-400">
                                {{ number_format($freelancer->average_rating ?? 0, 1) }}
                            </div>

                            <div class="flex justify-center gap-1 text-yellow-400 text-xl mt-3">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= round($freelancer->average_rating ?? 0))
                                        ★
                                    @else
                                        ☆
                                    @endif
                                @endfor
                            </div>

                            <p class="text-slate-400 mt-3">
                                {{ $totalReviews }} total reviews
                            </p>

                        </div>

                        <div class="space-y-3">

                            @foreach($ratingDistribution as $star => $count)

                                @php
                                    $percentage = $totalReviews > 0
                                        ? ($count / $totalReviews) * 100
                                        : 0;
                                @endphp

                                <div>

                                    <div class="flex items-center justify-between text-sm mb-1">
                                        <span>{{ $star }} Star</span>
                                        <span class="text-slate-400">{{ $count }}</span>
                                    </div>

                                    <div class="h-2 bg-slate-800 rounded-full overflow-hidden">
                                        <div class="h-full bg-yellow-400 rounded-full"
                                             style="width: {{ $percentage }}%">
                                        </div>
                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    @forelse($reviews as $review)

                        @php
                            $client = \App\Models\User::find($review->client_user_id);
                        @endphp

                        <div class="bg-slate-950 border border-white/10 rounded-3xl p-6 shadow-lg">

                            <div class="flex items-start justify-between gap-4">

                                <div class="flex items-center gap-4">

                                    <div class="w-14 h-14 rounded-2xl bg-indigo-600 flex items-center justify-center text-xl font-bold">
                                        {{ strtoupper(substr($client->name ?? 'C', 0, 1)) }}
                                    </div>

                                    <div>

                                        <h4 class="font-bold text-lg">
                                            {{ $client->name ?? 'Client' }}
                                        </h4>

                                        <p class="text-slate-500 text-sm">
                                            {{ $review->created_at->format('d M Y') }}
                                        </p>

                                    </div>

                                </div>

                                <div class="text-yellow-400 text-lg shrink-0">

                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            ★
                                        @else
                                            ☆
                                        @endif
                                    @endfor

                                </div>

                            </div>

                            <p class="text-slate-300 mt-6 leading-8">
                                {{ $review->comment ?? 'No comment added.' }}
                            </p>

                        </div>

                    @empty

                        <div class="md:col-span-2 bg-slate-950 border border-white/10 rounded-3xl p-10 text-center">

                            <div class="text-6xl mb-5">
                                ⭐
                            </div>

                            <h3 class="text-2xl font-bold">
                                No Reviews Yet
                            </h3>

                            <p class="text-slate-400 mt-3">
                                Client reviews will appear here after completed projects.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

        <div class="space-y-8">

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <h3 class="text-3xl font-bold mb-4">
                    Hire Freelancer
                </h3>

                <p class="text-slate-400 mb-6 leading-7">
                    Like this freelancer? Send a work request first. Chat unlocks after the freelancer is hired/approved.
                </p>

                <div class="space-y-4">

                    <a href="/client/requests/create"
                       class="block text-center bg-purple-600 hover:bg-purple-700 px-6 py-4 rounded-2xl font-bold transition">
                        Send Work Request
                    </a>

                    <a href="/client/freelancers"
                       class="block text-center bg-slate-800 hover:bg-slate-700 px-6 py-4 rounded-2xl font-bold transition">
                        Browse More Freelancers
                    </a>

                    <a href="/chat/start/{{ $freelancer->id }}"
                       class="block text-center bg-indigo-600 hover:bg-indigo-700 px-6 py-4 rounded-2xl font-bold transition">
                        Start Chat
                    </a>

                    @if($isSaved ?? false)

                        <form method="POST" action="/client/freelancers/{{ $freelancer->id }}/unsave">
                            @csrf

                            <button type="submit"
                                    class="w-full bg-red-600 hover:bg-red-700 px-6 py-4 rounded-2xl font-bold transition">
                                Remove from Saved
                            </button>
                        </form>

                    @else

                        <form method="POST" action="/client/freelancers/{{ $freelancer->id }}/save">
                            @csrf

                            <button type="submit"
                                    class="w-full bg-pink-600 hover:bg-pink-700 px-6 py-4 rounded-2xl font-bold transition">
                                Save Freelancer
                            </button>
                        </form>

                    @endif

                </div>

                <div class="mt-5 bg-slate-950 border border-white/10 rounded-2xl p-4">
                    <p class="text-slate-400 text-sm leading-6">
                        You can view any freelancer profile from Browse Freelancers. To work with them, create a request and approve their proposal.
                    </p>
                </div>

            </div>

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <h3 class="text-2xl font-bold mb-5">
                    Skills
                </h3>

                <div class="flex flex-wrap gap-3">

                    @forelse($skills as $skill)

                        <span class="bg-slate-950 border border-white/10 px-4 py-3 rounded-2xl text-sm text-slate-300 font-medium">
                            {{ $skill }}
                        </span>

                    @empty

                        <p class="text-slate-400">
                            No skills added yet.
                        </p>

                    @endforelse

                </div>

            </div>

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <h3 class="text-2xl font-bold mb-4">
                    Availability
                </h3>

                <p class="text-slate-300 leading-7">
                    {{ $freelancer->availability ?? 'Availability not specified' }}
                </p>

            </div>

        </div>

    </div>

</div>

@include('layouts.dashboard-end')