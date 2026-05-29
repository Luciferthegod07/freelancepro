<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-white">Add Client</h2>
            <p class="text-sm text-slate-400">Create a new client profile.</p>
        </div>
    </x-slot>

    <div class="max-w-3xl bg-white/10 border border-white/10 rounded-3xl p-8">
        <form method="POST" action="/freelancer/clients/store" class="space-y-5">
            @csrf

            <input name="name" placeholder="Client Name" required
                   class="w-full rounded-xl bg-slate-900 border-white/10 text-white">

            <input name="email" type="email" placeholder="Email"
                   class="w-full rounded-xl bg-slate-900 border-white/10 text-white">

            <input name="phone" placeholder="Phone"
                   class="w-full rounded-xl bg-slate-900 border-white/10 text-white">

            <input name="company" placeholder="Company"
                   class="w-full rounded-xl bg-slate-900 border-white/10 text-white">

            <textarea name="notes" placeholder="Client Notes"
                      class="w-full rounded-xl bg-slate-900 border-white/10 text-white min-h-32"></textarea>

            <button class="px-6 py-3 rounded-xl bg-indigo-500 hover:bg-indigo-600 font-bold">
                Save Client
            </button>
        </form>
    </div>
</x-app-layout>