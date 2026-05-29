@include('layouts.dashboard-start', ['title' => 'Manage Users'])

<div class="min-h-screen text-white">

    <div class="max-w-6xl mx-auto">

        <h1 class="text-3xl font-bold mb-6">
            Manage Users
        </h1>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-600 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-slate-900 rounded-2xl shadow-xl overflow-hidden border border-white/10">

            <table class="w-full text-left">

                <thead class="bg-slate-800">
                    <tr>
                        <th class="p-4">Name</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Current Role</th>
                        <th class="p-4">Change Role</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($users as $user)

                        <tr class="border-t border-white/10">

                            <td class="p-4">
                                {{ $user->name }}
                            </td>

                            <td class="p-4">
                                {{ $user->email }}
                            </td>

                            <td class="p-4 capitalize">
                                {{ $user->role }}
                            </td>

                            <td class="p-4">

                                @if($user->role === 'admin')

                                    <span class="bg-red-600 px-3 py-2 rounded-lg text-sm font-semibold">
                                        Super Admin
                                    </span>

                                @else

                                    <form method="POST"
                                          action="/admin/users/{{ $user->id }}/role"
                                          class="flex gap-2">

                                        @csrf

                                        <select name="role"
                                                style="background-color:#020617;
                                                       color:white;
                                                       border:1px solid #334155;
                                                       padding:8px;
                                                       border-radius:8px;">

                                            <option value="freelancer"
                                                {{ $user->role == 'freelancer' ? 'selected' : '' }}>
                                                Freelancer
                                            </option>

                                            <option value="client"
                                                {{ $user->role == 'client' ? 'selected' : '' }}>
                                                Client
                                            </option>

                                        </select>

                                        <button class="bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-lg">
                                            Update
                                        </button>

                                    </form>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <a href="/admin/dashboard"
           class="inline-block mt-6 text-indigo-400 hover:underline">
            Back to Dashboard
        </a>

    </div>

</div>

@include('layouts.dashboard-end')