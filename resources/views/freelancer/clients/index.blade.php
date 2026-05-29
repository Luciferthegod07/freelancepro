<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-white">Clients</h2>
            <p class="text-sm text-slate-400">Manage all your freelance clients.</p>
        </div>
    </x-slot>

    <div class="flex justify-end mb-6">
        <a href="/freelancer/clients/create"
           class="px-5 py-3 rounded-xl bg-indigo-500 hover:bg-indigo-600 font-semibold">
            + Add Client
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-emerald-500/10 border border-emerald-400/20 text-emerald-300 rounded-2xl p-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white/10 border border-white/10 rounded-3xl overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-white/10 text-slate-300">
                <tr>
                    <th class="p-4">Name</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Phone</th>
                    <th class="p-4">Company</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($clients as $client)
                    <tr class="border-t border-white/10">
                        <td class="p-4 font-semibold">{{ $client->name }}</td>
                        <td class="p-4 text-slate-300">{{ $client->email ?? '-' }}</td>
                        <td class="p-4 text-slate-300">{{ $client->phone ?? '-' }}</td>
                        <td class="p-4 text-slate-300">{{ $client->company ?? '-' }}</td>
                        <td class="p-4 flex gap-2">
                            <a href="/freelancer/clients/{{ $client->id }}/edit"
                               class="px-4 py-2 rounded-xl bg-blue-500/20 text-blue-300">
                                Edit
                            </a>

                            <form method="POST" action="/freelancer/clients/{{ $client->id }}/delete">
                                @csrf
                                <button onclick="return confirm('Delete this client?')"
                                        class="px-4 py-2 rounded-xl bg-red-500/20 text-red-300">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-slate-400">
                            No clients added yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>