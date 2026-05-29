<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-white">Projects</h2>
            <p class="text-sm text-slate-400">Manage all your freelance projects.</p>
        </div>
    </x-slot>

    <div class="flex justify-end mb-6">
        <a href="/freelancer/projects/create"
           class="px-5 py-3 rounded-xl bg-indigo-500 hover:bg-indigo-600 font-semibold">
            + Create Project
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
                    <th class="p-4">Project</th>
                    <th class="p-4">Client</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Budget</th>
                    <th class="p-4">Deadline</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($projects as $project)
                    <tr class="border-t border-white/10">
                        <td class="p-4">
                            <div class="font-semibold">{{ $project->title }}</div>
                            <div class="text-sm text-slate-400">
                                {{ $project->description }}
                            </div>
                        </td>

                        <td class="p-4 text-slate-300">
                            {{ $project->client->name ?? '-' }}
                        </td>

                        <td class="p-4">
                            @if($project->status === 'pending')
                                <span class="px-3 py-1 rounded-full text-xs bg-amber-500/20 text-amber-300">
                                    Pending
                                </span>
                            @elseif($project->status === 'ongoing')
                                <span class="px-3 py-1 rounded-full text-xs bg-blue-500/20 text-blue-300">
                                    Ongoing
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs bg-emerald-500/20 text-emerald-300">
                                    Completed
                                </span>
                            @endif
                        </td>

                        <td class="p-4 text-slate-300">
                            ₹{{ $project->budget }}
                        </td>

                        <td class="p-4 text-slate-300">
                            {{ $project->deadline ?? '-' }}
                        </td>

                        <td class="p-4 flex gap-2">
                            <a href="/freelancer/projects/{{ $project->id }}/edit"
                               class="px-4 py-2 rounded-xl bg-blue-500/20 text-blue-300">
                                Edit
                            </a>

                            <form method="POST" action="/freelancer/projects/{{ $project->id }}/delete">
                                @csrf
                                <button onclick="return confirm('Delete this project?')"
                                        class="px-4 py-2 rounded-xl bg-red-500/20 text-red-300">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-400">
                            No projects created yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>