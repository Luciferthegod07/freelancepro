<section>

    <header>
        <h2 class="text-2xl font-bold text-white">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-2 text-sm text-slate-400">
            {{ __('Ensure your account is using a secure password.') }}
        </p>
    </header>

    <form method="post"
          action="{{ route('password.update') }}"
          class="mt-8 space-y-6">

        @csrf
        @method('put')

        <!-- Current Password -->
        <div>

            <label for="update_password_current_password"
                   class="block mb-2 text-sm font-medium text-slate-300">
                Current Password
            </label>

            <input id="update_password_current_password"
                   name="current_password"
                   type="password"
                   autocomplete="current-password"
                   class="w-full rounded-2xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-white/10 px-5 py-3 text-black dark:text-white focus:outline-none focus:border-indigo-500">

            @error('current_password', 'updatePassword')
                <p class="mt-2 text-sm text-red-400">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- New Password -->
        <div>

            <label for="update_password_password"
                   class="block mb-2 text-sm font-medium text-slate-300">
                New Password
            </label>

            <input id="update_password_password"
                   name="password"
                   type="password"
                   autocomplete="new-password"
                   class="w-full rounded-2xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-white/10 px-5 py-3 text-black dark:text-white focus:outline-none focus:border-indigo-500">

            @error('password', 'updatePassword')
                <p class="mt-2 text-sm text-red-400">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- Confirm Password -->
        <div>

            <label for="update_password_password_confirmation"
                   class="block mb-2 text-sm font-medium text-slate-300">
                Confirm Password
            </label>

            <input id="update_password_password_confirmation"
                   name="password_confirmation"
                   type="password"
                   autocomplete="new-password"
                   class="w-full rounded-2xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-white/10 px-5 py-3 text-black dark:text-white focus:outline-none focus:border-indigo-500">

            @error('password_confirmation', 'updatePassword')
                <p class="mt-2 text-sm text-red-400">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- Save -->
        <div class="flex items-center gap-4">

            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 px-6 py-3 rounded-2xl font-semibold transition">
                Update Password
            </button>

            @if (session('status') === 'password-updated')

                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2000)"
                   class="text-sm text-green-400">
                    Password Updated.
                </p>

            @endif

        </div>

    </form>

</section>