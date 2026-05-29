@include('layouts.dashboard-start', ['title' => 'Freelancer Profile'])

@php
    $portfolios = \App\Models\Portfolio::where('user_id', auth()->id())
        ->latest()
        ->get();

    $user = auth()->user();

    $skills = $user->skills
        ? array_filter(array_map('trim', explode(',', $user->skills)))
        : [];
@endphp

<div class="max-w-7xl mx-auto space-y-8">

    @if(session('success'))
        <div class="bg-green-600 border border-green-500 rounded-2xl p-5 shadow-xl">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-600 border border-red-500 rounded-2xl p-5 shadow-xl">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-gradient-to-br from-indigo-600/30 to-purple-600/10 border border-indigo-400/20 rounded-3xl p-6 md:p-10 shadow-xl overflow-hidden relative">

        <div class="absolute -right-20 -top-20 w-72 h-72 bg-indigo-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 -bottom-20 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">

            <div class="flex items-center gap-6">

                <div class="relative">

                    <img src="{{ $user->profile_image_url }}"
                         class="w-28 h-28 rounded-3xl object-cover border-4 border-white/10 shadow-xl"
                         alt="{{ $user->name }}">

                    <span class="absolute bottom-1 right-1 w-5 h-5 rounded-full border-2 border-slate-900
                        {{ $user->status === 'active'
                            ? 'bg-green-400'
                            : ($user->status === 'busy'
                                ? 'bg-yellow-400'
                                : 'bg-slate-400') }}">
                    </span>

                </div>

                <div>

                    <div class="flex flex-wrap items-center gap-3 mb-3">

                        <span class="px-4 py-2 rounded-full text-sm font-semibold
                            {{ $user->status === 'active'
                                ? 'bg-green-500/20 text-green-300'
                                : ($user->status === 'busy'
                                    ? 'bg-yellow-500/20 text-yellow-300'
                                    : 'bg-slate-500/20 text-slate-300') }}">

                            {{ ucfirst($user->status ?? 'offline') }}

                        </span>

                        <span class="px-4 py-2 rounded-full text-sm font-semibold bg-indigo-500/20 text-indigo-300 capitalize">
                            {{ $user->role }}
                        </span>

                    </div>

                    <h1 class="text-4xl md:text-5xl font-black">
                        {{ $user->name }}
                    </h1>

                    <p class="text-slate-300 mt-3 max-w-2xl leading-8">
                        Manage your freelancer profile, services, portfolio, pricing and public showcase page.
                    </p>

                </div>

            </div>

            <div class="flex flex-col sm:flex-row gap-3">

                <a href="/client/freelancers/{{ $user->id }}"
                   target="_blank"
                   class="bg-slate-950/70 hover:bg-slate-950 border border-white/10 px-6 py-4 rounded-2xl font-bold text-center">
                    Public Profile
                </a>

                <a href="/freelancer/dashboard"
                   class="bg-indigo-600 hover:bg-indigo-700 px-6 py-4 rounded-2xl font-bold text-center shadow-xl">
                    Dashboard
                </a>

            </div>

        </div>

    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

        <div class="xl:col-span-2">

            <form method="POST"
                  action="/freelancer/profile/update"
                  enctype="multipart/form-data"
                  class="space-y-8">
                @csrf

                <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 md:p-8 shadow-xl">

                    <div class="mb-8">
                        <h2 class="text-3xl font-bold">
                            Basic Information
                        </h2>

                        <p class="text-slate-400 mt-2">
                            Update your freelancer identity and profile appearance.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="md:col-span-2">
                            <label class="block mb-2 text-slate-300">
                                Profile Image
                            </label>

                            <input type="file"
                                   name="profile_image"
                                   accept="image/*"
                                   class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-4">

                            <p class="text-xs text-slate-500 mt-2">
                                JPG, PNG or WEBP image recommended.
                            </p>
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Full Name
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-3 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Status
                            </label>

                            <select name="status"
                                    class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-3 focus:outline-none focus:border-indigo-500">

                                <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="busy" {{ $user->status === 'busy' ? 'selected' : '' }}>
                                    Busy
                                </option>

                                <option value="offline" {{ $user->status === 'offline' ? 'selected' : '' }}>
                                    Offline
                                </option>

                            </select>
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Freelancer Category
                            </label>

                            <input type="text"
                                   name="freelancer_category"
                                   value="{{ old('freelancer_category', $user->freelancer_category) }}"
                                   placeholder="Web Development"
                                   class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-3 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Skills
                            </label>

                            <input type="text"
                                   name="skills"
                                   value="{{ old('skills', $user->skills) }}"
                                   placeholder="Laravel, PHP, Python, React"
                                   class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-3 focus:outline-none focus:border-indigo-500">

                            <p class="text-xs text-slate-500 mt-2">
                                Separate skills with commas.
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block mb-2 text-slate-300">
                                Bio
                            </label>

                            <textarea name="bio"
                                      rows="5"
                                      placeholder="Tell clients about yourself..."
                                      class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-4 focus:outline-none focus:border-indigo-500">{{ old('bio', $user->bio) }}</textarea>
                        </div>

                    </div>

                </div>

                <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 md:p-8 shadow-xl">

                    <div class="mb-8">
                        <h2 class="text-3xl font-bold">
                            Service Information
                        </h2>

                        <p class="text-slate-400 mt-2">
                            Showcase the service you offer to clients.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="md:col-span-2">
                            <label class="block mb-2 text-slate-300">
                                Service Title
                            </label>

                            <input type="text"
                                   name="service_title"
                                   value="{{ old('service_title', $user->service_title) }}"
                                   placeholder="Full Stack Web Developer"
                                   class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-3 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block mb-2 text-slate-300">
                                Service Description
                            </label>

                            <textarea name="service_description"
                                      rows="6"
                                      placeholder="Describe your service professionally..."
                                      class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-4 focus:outline-none focus:border-indigo-500">{{ old('service_description', $user->service_description) }}</textarea>
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Starting Price (₹)
                            </label>

                            <input type="number"
                                   min="0"
                                   name="starting_price"
                                   value="{{ old('starting_price', $user->starting_price) }}"
                                   class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-3 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Experience
                            </label>

                            <input type="text"
                                   name="experience"
                                   value="{{ old('experience', $user->experience) }}"
                                   placeholder="2+ Years"
                                   class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-3 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Hourly Rate (₹)
                            </label>

                            <input type="number"
                                   min="0"
                                   name="hourly_rate"
                                   value="{{ old('hourly_rate', $user->hourly_rate) }}"
                                   class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-3 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Availability
                            </label>

                            <input type="text"
                                   name="availability"
                                   value="{{ old('availability', $user->availability) }}"
                                   placeholder="Available Full Time"
                                   class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-3 focus:outline-none focus:border-indigo-500">
                        </div>

                    </div>

                </div>

                <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 md:p-8 shadow-xl">

                    <div class="mb-8">
                        <h2 class="text-3xl font-bold">
                            Social Links
                        </h2>

                        <p class="text-slate-400 mt-2">
                            Add your professional social and portfolio links.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="block mb-2 text-slate-300">
                                LinkedIn URL
                            </label>

                            <input type="url"
                                   name="linkedin_url"
                                   value="{{ old('linkedin_url', $user->linkedin_url) }}"
                                   placeholder="https://linkedin.com/in/username"
                                   class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-3 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Instagram URL
                            </label>

                            <input type="url"
                                   name="instagram_url"
                                   value="{{ old('instagram_url', $user->instagram_url) }}"
                                   placeholder="https://instagram.com/username"
                                   class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-3 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                GitHub URL
                            </label>

                            <input type="url"
                                   name="github_url"
                                   value="{{ old('github_url', $user->github_url) }}"
                                   placeholder="https://github.com/username"
                                   class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-3 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block mb-2 text-slate-300">
                                Portfolio Website
                            </label>

                            <input type="url"
                                   name="website_url"
                                   value="{{ old('website_url', $user->website_url) }}"
                                   placeholder="https://yourwebsite.com"
                                   class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-3 focus:outline-none focus:border-indigo-500">
                        </div>

                    </div>

                </div>

                <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 md:p-8 shadow-xl">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

                        <div>
                            <h2 class="text-2xl font-bold">
                                Save Profile Changes
                            </h2>

                            <p class="text-slate-400 mt-2">
                                Keep your freelancer profile updated for better client reach.
                            </p>
                        </div>

                        <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 px-8 py-4 rounded-2xl font-bold shadow-xl">
                            Save Profile
                        </button>

                    </div>

                </div>

            </form>

        </div>

        <div class="space-y-8">

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <div class="flex items-center justify-between gap-4 mb-6">

                    <div>
                        <h2 class="text-2xl font-bold">
                            Skills
                        </h2>

                        <p class="text-slate-400 text-sm mt-1">
                            Your highlighted expertise
                        </p>
                    </div>

                    <span class="bg-indigo-600/20 text-indigo-300 px-3 py-2 rounded-xl text-sm font-bold">
                        {{ count($skills) }}
                    </span>

                </div>

                <div class="flex flex-wrap gap-3">

                    @forelse($skills as $skill)

                        <span class="px-4 py-2 rounded-xl bg-indigo-600/20 text-indigo-300 text-sm font-semibold border border-indigo-500/20">
                            {{ $skill }}
                        </span>

                    @empty

                        <p class="text-slate-500 text-sm">
                            Add skills to improve your visibility.
                        </p>

                    @endforelse

                </div>

            </div>

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">

                <div class="flex items-center justify-between gap-4 mb-6">

                    <div>
                        <h2 class="text-2xl font-bold">
                            Portfolio Gallery
                        </h2>

                        <p class="text-slate-400 text-sm mt-1">
                            Public work showcase
                        </p>
                    </div>

                    <span class="bg-purple-600/20 text-purple-300 px-3 py-2 rounded-xl text-sm font-bold">
                        {{ $portfolios->count() }}
                    </span>

                </div>

                <form method="POST"
                      action="/freelancer/portfolio/store"
                      enctype="multipart/form-data"
                      class="space-y-4 mb-8">
                    @csrf

                    <div>
                        <input type="text"
                               name="title"
                               placeholder="Portfolio project title"
                               required
                               class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-3 focus:outline-none focus:border-purple-500">
                    </div>

                    <div>
                        <textarea name="description"
                                  rows="4"
                                  placeholder="Project description"
                                  class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-4 focus:outline-none focus:border-purple-500"></textarea>
                    </div>

                    <div>
                        <input type="file"
                               name="file"
                               accept="image/*,video/*,.pdf"
                               required
                               class="w-full rounded-2xl bg-slate-950 border border-white/10 text-white px-4 py-4">
                    </div>

                    <button type="submit"
                            class="w-full bg-purple-600 hover:bg-purple-700 px-5 py-4 rounded-2xl font-bold">
                        Upload Portfolio Work
                    </button>

                </form>

                <div class="space-y-5">

                    @forelse($portfolios as $portfolio)

                        @php
                            $extension = pathinfo($portfolio->file, PATHINFO_EXTENSION);
                        @endphp

                        <div class="bg-slate-950 border border-white/10 rounded-2xl overflow-hidden">

                            @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'webp']))

                                <img src="{{ asset('storage/' . $portfolio->file) }}"
                                     class="w-full h-52 object-cover"
                                     alt="{{ $portfolio->title }}">

                            @elseif(in_array(strtolower($extension), ['mp4', 'mov', 'webm']))

                                <video controls class="w-full h-52 object-cover bg-black">
                                    <source src="{{ asset('storage/' . $portfolio->file) }}">
                                </video>

                            @else

                                <div class="h-52 flex items-center justify-center bg-slate-900 text-6xl">
                                    📄
                                </div>

                            @endif

                            <div class="p-5">

                                <h3 class="text-xl font-bold">
                                    {{ $portfolio->title }}
                                </h3>

                                <p class="text-slate-400 text-sm leading-7 mt-2">
                                    {{ $portfolio->description }}
                                </p>

                                <div class="flex items-center justify-between gap-3 mt-5">

                                    <a href="{{ asset('storage/' . $portfolio->file) }}"
                                       target="_blank"
                                       class="bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-xl text-sm font-semibold">
                                        View Work
                                    </a>

                                    <form method="POST"
                                          action="/freelancer/portfolio/{{ $portfolio->id }}/delete">
                                        @csrf

                                        <button type="submit"
                                                class="bg-red-600/20 hover:bg-red-600/30 text-red-300 px-4 py-2 rounded-xl text-sm font-semibold">
                                            Delete
                                        </button>
                                    </form>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="bg-slate-950 border border-white/10 rounded-2xl p-8 text-center">

                            <div class="text-5xl mb-4">
                                🎨
                            </div>

                            <h3 class="text-xl font-bold">
                                No portfolio uploaded
                            </h3>

                            <p class="text-slate-400 mt-2">
                                Upload projects, designs, videos or PDFs to impress clients.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

@include('layouts.dashboard-end')