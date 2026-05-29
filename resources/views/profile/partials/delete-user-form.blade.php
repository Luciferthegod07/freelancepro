<section class="space-y-6">

    <header>

        <h2 class="text-2xl font-bold text-red-400">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-2 text-sm text-slate-400">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}
        </p>

    </header>

    <button x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="bg-red-600 hover:bg-red-700 px-6 py-3 rounded-2xl font-semibold transition text-white">
        Delete Account
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>

        <form method="post"
              action="{{ route('profile.destroy') }}"
              class="p-6 bg-white dark:bg-slate-900">

            @csrf
            @method('delete')

            <h2 class="text-2xl font-bold text-black dark:text-white">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">
                {{ __('Please enter your password to confirm account deletion.') }}
            </p>

            <div class="mt-6">

                <input id="password"
                       name="password"
                       type="password"
                       placeholder="Password"
                       class="w-full rounded-2xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-white/10 px-5 py-3 text-black dark:text-white focus:outline-none focus:border-red-500">

                @error('password', 'userDeletion')
                    <p class="mt-2 text-sm text-red-400">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <div class="mt-6 flex justify-end gap-3">

                <button type="button"
                        x-on:click="$dispatch('close')"
                        class="px-5 py-3 rounded-2xl bg-slate-200 dark:bg-slate-800 text-black dark:text-white">
                    Cancel
                </button>

                <button type="submit"
                        class="px-5 py-3 rounded-2xl bg-red-600 hover:bg-red-700 text-white font-semibold">
                    Delete Account
                </button>

            </div>

        </form>

    </x-modal>

</section>