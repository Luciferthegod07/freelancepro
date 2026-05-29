@include('layouts.dashboard-start', ['title' => 'Freelancer Profile'])

@php
    $portfolios = \App\Models\Portfolio::where('user_id', auth()->id())
        ->latest()
        ->get();
@endphp

<div class="max-w-7xl mx-auto space-y-8">

    @if(session('success'))
        <div class="bg-green-600 border border-green-500 rounded-2xl p-5 shadow-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-600 border border-red-500 rounded-2xl p-5 shadow-lg">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

        <!-- LEFT PROFILE CARD -->
        <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 shadow-xl h-fit">

            <div class="flex flex-col items-center text-center">

                <img src="{{ auth()->user()->profile_image_url }}"
                     class="w-36 h-36 rounded-full object-cover border-4 border-indigo-500 shadow-xl"
                     alt="Profile Image">

                <h2 class="text-3xl font-bold mt-5">
                    {{ auth()->user()->name }}
                </h2>

                <p class="text-indigo-400 mt-2 font-semibold">
                    {{ auth()->user()->service_title ?? 'Freelancer' }}
                </p>

                <div class="mt-5 flex items-center gap-3">

                    @if(auth()->user()->status === 'active')
                        <span class="bg-green-500/20 text-green-300 px-4 py-2 rounded-full text-sm">
                            🟢 Active
                        </span>
                    @elseif(auth()->user()->status === 'busy')
                        <span class="bg-yellow-500/20 text-yellow-300 px-4 py-2 rounded-full text-sm">
                            🟡 Busy
                        </span>
                    @else
                        <span class="bg-slate-700 text-slate-300 px-4 py-2 rounded-full text-sm">
                            ⚪ Offline
                        </span>
                    @endif

                </div>

            </div>

            <div class="mt-8 space-y-5">

                <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">
                    <p class="text-slate-400 text-sm mb-2">
                        Skills
                    </p>

                    <p class="leading-7">
                        {{ auth()->user()->skills ?: 'No skills added yet.' }}
                    </p>
                </div>

                <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">
                    <p class="text-slate-400 text-sm mb-2">
                        Experience
                    </p>

                    <p>
                        {{ auth()->user()->experience ?: 'Not specified' }}
                    </p>
                </div>

                <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">
                    <p class="text-slate-400 text-sm mb-2">
                        Hourly Rate
                    </p>

                    <p class="text-2xl font-bold text-green-400">
                        ₹{{ number_format(auth()->user()->hourly_rate ?? 0, 2) }}
                    </p>
                </div>

                <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">
                    <p class="text-slate-400 text-sm mb-3">
                        Social Links
                    </p>

                    <div class="space-y-3">

                        @if(auth()->user()->instagram_url)
                            <a href="{{ auth()->user()->instagram_url }}"
                               target="_blank"
                               class="block text-pink-400 hover:underline">
                                Instagram
                            </a>
                        @endif

                        @if(auth()->user()->linkedin_url)
                            <a href="{{ auth()->user()->linkedin_url }}"
                               target="_blank"
                               class="block text-blue-400 hover:underline">
                                LinkedIn
                            </a>
                        @endif

                        @if(auth()->user()->github_url)
                            <a href="{{ auth()->user()->github_url }}"
                               target="_blank"
                               class="block text-slate-300 hover:underline">
                                GitHub
                            </a>
                        @endif

                        @if(auth()->user()->portfolio_url)
                            <a href="{{ auth()->user()->portfolio_url }}"
                               target="_blank"
                               class="block text-indigo-400 hover:underline">
                                Portfolio Website
                            </a>
                        @endif

                    </div>
                </div>

            </div>

        </div>

        <!-- RIGHT FORM -->
        <div class="xl:col-span-2 space-y-8">

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 shadow-xl">

                <h2 class="text-3xl font-bold mb-2">
                    Freelancer Service Profile
                </h2>

                <p class="text-slate-400 mb-8">
                    Clients will see this publicly.
                </p>

                <form method="POST"
                      action="/freelancer/profile/update"
                      enctype="multipart/form-data"
                      class="space-y-6">

                    @csrf

                    <!-- Profile Image -->
                    <div>
                        <label class="block mb-2 text-slate-300">
                            Profile Image
                        </label>

                        <input type="file"
                               name="profile_image"
                               accept=".jpg,.jpeg,.png,.webp"
                               class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Status -->
                        <div>
                            <label class="block mb-2 text-slate-300">
                                Availability Status
                            </label>

                            <select name="status"
                                    class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">

                                <option value="active"
                                    {{ auth()->user()->status == 'active' ? 'selected' : '' }}>
                                    🟢 Active
                                </option>

                                <option value="offline"
                                    {{ auth()->user()->status == 'offline' ? 'selected' : '' }}>
                                    ⚪ Offline
                                </option>

                                <option value="busy"
                                    {{ auth()->user()->status == 'busy' ? 'selected' : '' }}>
                                    🟡 Busy
                                </option>

                            </select>
                        </div>

                        <!-- Category -->
                        <div>
                            <label class="block mb-2 text-slate-300">
                                Freelancer Category
                            </label>

                            <select name="freelancer_category"
                                    class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">

                                <option value="">Select Category</option>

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
                                        {{ auth()->user()->freelancer_category == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>

                                @endforeach

                            </select>
                        </div>

                    </div>

                    <!-- Skills -->
                    <div>
                        <label class="block mb-2 text-slate-300">
                            Skills
                        </label>

                        <input type="text"
                               name="skills"
                               value="{{ auth()->user()->skills }}"
                               placeholder="Laravel, React, Python, Photoshop..."
                               class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                    </div>

                    <!-- Experience + Availability -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Experience
                            </label>

                            <input type="text"
                                   name="experience"
                                   value="{{ auth()->user()->experience }}"
                                   placeholder="3 Years"
                                   class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Availability
                            </label>

                            <input type="text"
                                   name="availability"
                                   value="{{ auth()->user()->availability }}"
                                   placeholder="Full Time / Part Time"
                                   class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                        </div>

                    </div>

                    <!-- Service Title -->
                    <div>
                        <label class="block mb-2 text-slate-300">
                            Service Title
                        </label>

                        <input type="text"
                               name="service_title"
                               value="{{ auth()->user()->service_title }}"
                               placeholder="I will build modern SaaS applications"
                               class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                    </div>

                    <!-- Service Description -->
                    <div>
                        <label class="block mb-2 text-slate-300">
                            Service Description
                        </label>

                        <textarea name="service_description"
                                  rows="6"
                                  class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">{{ auth()->user()->service_description }}</textarea>
                    </div>

                    <!-- Bio -->
                    <div>
                        <label class="block mb-2 text-slate-300">
                            Freelancer Bio
                        </label>

                        <textarea name="bio"
                                  rows="5"
                                  class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">{{ auth()->user()->bio }}</textarea>
                    </div>

                    <!-- Pricing -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Starting Price
                            </label>

                            <input type="number"
                                   name="starting_price"
                                   min="1"
                                   max="500000"
                                   value="{{ auth()->user()->starting_price }}"
                                   placeholder="Starting project price"
                                   class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Hourly Rate
                            </label>

                            <input type="number"
                                   name="hourly_rate"
                                   min="1"
                                   max="500000"
                                   value="{{ auth()->user()->hourly_rate }}"
                                   placeholder="Hourly rate"
                                   class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                        </div>

                    </div>

                    <!-- Social Links -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Instagram URL
                            </label>

                            <input type="url"
                                   name="instagram_url"
                                   value="{{ auth()->user()->instagram_url }}"
                                   placeholder="https://instagram.com/username"
                                   class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                LinkedIn URL
                            </label>

                            <input type="url"
                                   name="linkedin_url"
                                   value="{{ auth()->user()->linkedin_url }}"
                                   placeholder="https://linkedin.com/in/username"
                                   class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                GitHub URL
                            </label>

                            <input type="url"
                                   name="github_url"
                                   value="{{ auth()->user()->github_url }}"
                                   placeholder="https://github.com/username"
                                   class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Portfolio Website
                            </label>

                            <input type="url"
                                   name="portfolio_url"
                                   value="{{ auth()->user()->portfolio_url }}"
                                   placeholder="https://yourportfolio.com"
                                   class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                        </div>

                    </div>

                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 px-8 py-4 rounded-2xl font-bold shadow-xl transition">
                        Save Freelancer Profile
                    </button>

                </form>

            </div>

            <!-- PORTFOLIO -->
            <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 shadow-xl">

                <h2 class="text-3xl font-bold mb-2">
                    Portfolio Showcase
                </h2>

                <p class="text-slate-400 mb-8">
                    Upload your previous work and impress clients.
                </p>

                <form method="POST"
                      action="/freelancer/portfolio/store"
                      enctype="multipart/form-data"
                      class="space-y-6">
                    @csrf

                    <div>
                        <label class="block mb-2 text-slate-300">
                            Portfolio Title
                        </label>

                        <input type="text"
                               name="title"
                               required
                               placeholder="Example: SaaS Dashboard UI"
                               class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                    </div>

                    <div>
                        <label class="block mb-2 text-slate-300">
                            Description
                        </label>

                        <textarea name="description"
                                  rows="4"
                                  class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white"></textarea>
                    </div>

                    <div>
                        <label class="block mb-2 text-slate-300">
                            Project URL
                        </label>

                        <input type="url"
                               name="project_url"
                               placeholder="https://example.com"
                               class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                    </div>

                    <div>
                        <label class="block mb-2 text-slate-300">
                            Upload File
                        </label>

                        <input type="file"
                               name="portfolio_file"
                               accept=".jpg,.jpeg,.png,.webp,.pdf"
                               class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                    </div>

                    <button type="submit"
                            class="bg-purple-600 hover:bg-purple-700 px-8 py-4 rounded-2xl font-bold shadow-xl transition">
                        Add Portfolio Item
                    </button>

                </form>

            </div>

            <!-- PORTFOLIO LIST -->
            <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 shadow-xl">

                <h2 class="text-3xl font-bold mb-8">
                    Your Portfolio Items
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    @forelse($portfolios as $portfolio)

                        <div class="bg-slate-950 border border-white/10 rounded-3xl overflow-hidden">

                            @if($portfolio->file_path)

                                @php
                                    $fileUrl = asset('storage/' . $portfolio->file_path);
                                    $extension = strtolower(pathinfo($portfolio->file_path, PATHINFO_EXTENSION));
                                @endphp

                                @if(in_array($extension, ['jpg', 'jpeg', 'png', 'webp']))

                                    <img src="{{ $fileUrl }}"
                                         class="w-full h-56 object-cover"
                                         alt="{{ $portfolio->title }}">

                                @else

                                    <a href="{{ $fileUrl }}"
                                       target="_blank"
                                       class="block p-8 bg-slate-900 text-indigo-400 hover:underline">
                                        View PDF / File
                                    </a>

                                @endif

                            @endif

                            <div class="p-6">

                                <h3 class="text-2xl font-bold">
                                    {{ $portfolio->title }}
                                </h3>

                                <p class="text-slate-400 mt-3 leading-7">
                                    {{ $portfolio->description ?? 'No description added.' }}
                                </p>

                                @if($portfolio->project_url)
                                    <a href="{{ $portfolio->project_url }}"
                                       target="_blank"
                                       class="inline-block mt-5 text-indigo-400 hover:underline">
                                        Visit Project
                                    </a>
                                @endif

                                <form method="POST"
                                      action="/freelancer/portfolio/{{ $portfolio->id }}/delete"
                                      class="mt-6">
                                    @csrf

                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 px-5 py-3 rounded-xl font-semibold">
                                        Delete
                                    </button>
                                </form>

                            </div>

                        </div>

                    @empty

                        <div class="md:col-span-2 bg-slate-950 border border-white/10 rounded-2xl p-8 text-center text-slate-400">
                            No portfolio items added yet.
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

@include('layouts.dashboard-end')