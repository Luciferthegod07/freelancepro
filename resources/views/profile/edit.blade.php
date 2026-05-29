@include('layouts.dashboard-start', ['title' => 'Account Details'])

<div class="max-w-5xl mx-auto space-y-8">

    <div>
        <h1 class="text-4xl font-bold">
            Account Details
        </h1>

        <p class="text-slate-400 mt-2">
            Manage your profile information, password, and account settings.
        </p>
    </div>

    <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 shadow-xl">
        <h2 class="text-2xl font-bold mb-6">
            Profile Information
        </h2>

        <div class="max-w-xl">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 shadow-xl">
        <h2 class="text-2xl font-bold mb-6">
            Update Password
        </h2>

        <div class="max-w-xl">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <div class="bg-red-950/40 border border-red-500/20 rounded-3xl p-8 shadow-xl">
        <h2 class="text-2xl font-bold mb-6 text-red-300">
            Delete Account
        </h2>

        <div class="max-w-xl">
            @include('profile.partials.delete-user-form')
        </div>
    </div>

</div>

@include('layouts.dashboard-end')