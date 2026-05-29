<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-white">Edit Client</h2>
            <p class="text-sm text-slate-400">Update client information.</p>
        </div>
    </x-slot>

    <div class="max-w-3xl bg-white/10 border border-white/10 rounded-3xl p-8">
        <form method="POST" action="/freelancer/clients/{{ $client->id }}/update" class="space-y-5">
            @csrf

            <input name="name" value="{{ $client->name }}" required
                   class="w-full rounded-xl bg-slate-900 border-white/10 text-white">

            <input name="email" type="email" value="{{ $client->email }}"
                   class="w-full rounded-xl bg-slate-900 border-white/10 text-white">

            <input name="phone" value="{{ $client->phone }}"
                   class="w-full rounded-xl bg-slate-900 border-white/10 text-white">

            <input name="company" value="{{ $client->company }}"
                   class="w-full rounded-xl bg-slate-900 border-white/10 text-white">

            <textarea name="notes"
                      class="w-full rounded-xl bg-slate-900 border-white/10 text-white min-h-32">{{ $client->notes }}</textarea>

            <button class="px-6 py-3 rounded-xl bg-indigo-500 hover:bg-indigo-600 font-bold">
                Update Client
            </button>
        </form>
    </div>
</x-app-layout>