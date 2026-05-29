<section>
    <header>
        <h2 class="text-2xl font-bold text-white">
            Profile Information
        </h2>

        <p class="mt-2 text-sm text-slate-400">
            Update your account profile, image, status and social links.
        </p>
    </header>

    <form method="post"
          action="{{ route('profile.update') }}"
          enctype="multipart/form-data"
          class="mt-8 space-y-6">

        @csrf
        @method('patch')

        <div class="flex items-center gap-5">
            <img src="{{ $user->profile_image_url }}"
                 class="w-24 h-24 rounded-3xl object-cover border border-white/10">

            <div>
                <label class="block mb-2 text-sm text-slate-300">
                    Profile Image
                </label>

                <input type="file"
                       name="profile_image"
                       accept="image/*"
                       class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
            </div>
        </div>

        <div>
            <label class="block mb-2 text-sm text-slate-300">Status</label>

            <select name="status"
                    class="w-full rounded-2xl bg-slate-950 border border-white/10 px-5 py-3 text-white">
                <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active</option>
                <option value="busy" {{ old('status', $user->status) === 'busy' ? 'selected' : '' }}>Busy</option>
                <option value="offline" {{ old('status', $user->status) === 'offline' ? 'selected' : '' }}>Offline</option>
            </select>
        </div>

        <div>
            <label class="block mb-2 text-sm text-slate-300">Name</label>

            <input name="name"
                   type="text"
                   value="{{ old('name', $user->name) }}"
                   required
                   class="w-full rounded-2xl bg-slate-950 border border-white/10 px-5 py-3 text-white">
        </div>

        <div>
            <label class="block mb-2 text-sm text-slate-300">Email</label>

            <input name="email"
                   type="email"
                   value="{{ old('email', $user->email) }}"
                   required
                   class="w-full rounded-2xl bg-slate-950 border border-white/10 px-5 py-3 text-white">
        </div>

        <div>
            <label class="block mb-2 text-sm text-slate-300">Bio / About</label>

            <textarea name="bio"
                      rows="4"
                      maxlength="1000"
                      class="w-full rounded-2xl bg-slate-950 border border-white/10 px-5 py-3 text-white">{{ old('bio', $user->bio) }}</textarea>
        </div>

        <div>
            <label class="block mb-2 text-sm text-slate-300">Skills / Interests</label>

            <input name="skills"
                   type="text"
                   value="{{ old('skills', $user->skills) }}"
                   placeholder="Laravel, UI Design, Marketing..."
                   class="w-full rounded-2xl bg-slate-950 border border-white/10 px-5 py-3 text-white">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <input name="portfolio_url" type="url" value="{{ old('portfolio_url', $user->portfolio_url) }}" placeholder="Portfolio URL" class="w-full rounded-2xl bg-slate-950 border border-white/10 px-5 py-3 text-white">
            <input name="linkedin_url" type="url" value="{{ old('linkedin_url', $user->linkedin_url) }}" placeholder="LinkedIn URL" class="w-full rounded-2xl bg-slate-950 border border-white/10 px-5 py-3 text-white">
            <input name="github_url" type="url" value="{{ old('github_url', $user->github_url) }}" placeholder="GitHub URL" class="w-full rounded-2xl bg-slate-950 border border-white/10 px-5 py-3 text-white">
            <input name="instagram_url" type="url" value="{{ old('instagram_url', $user->instagram_url) }}" placeholder="Instagram URL" class="w-full rounded-2xl bg-slate-950 border border-white/10 px-5 py-3 text-white">
        </div>

        <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 px-6 py-3 rounded-2xl font-semibold">
            Save Changes
        </button>

        @if (session('status') === 'profile-updated')
            <p class="text-sm text-green-400">
                Saved Successfully.
            </p>
        @endif
    </form>
</section>