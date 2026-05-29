<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-white">Create Invoice</h2>
            <p class="text-sm text-slate-400">Invoices can only be created for completed projects.</p>
        </div>
    </x-slot>

    @if($projects->count() === 0)
        <div class="bg-amber-500/10 border border-amber-400/20 text-amber-300 rounded-3xl p-6">
            Complete a project first before creating an invoice.
        </div>
    @else
        <div class="max-w-4xl bg-white/10 border border-white/10 rounded-3xl p-8">
            <form method="POST" action="/freelancer/invoices/store" class="space-y-5">
                @csrf

                <select name="project_id"
                    class="w-full rounded-xl bg-slate-900 border-white/10 text-white" required>
                    <option value="">Select Completed Project</option>

                    @foreach($projects as $project)
                        <option value="{{ $project->id }}">
                            {{ $project->title }} — {{ $project->client->name ?? 'No Client' }}
                        </option>
                    @endforeach
                </select>

                <input name="amount"
                       type="number"
                       step="0.01"
                       placeholder="Invoice Amount"
                       required
                       class="w-full rounded-xl bg-slate-900 border-white/10 text-white">

                <select name="status"
                    class="w-full rounded-xl bg-slate-900 border-white/10 text-white">
                    <option value="pending">Pending</option>
                    <option value="paid">Paid</option>
                </select>

                <input name="due_date"
                       type="date"
                       class="w-full rounded-xl bg-slate-900 border-white/10 text-white">

                <textarea name="notes"
                    placeholder="Invoice Notes"
                    class="w-full rounded-xl bg-slate-900 border-white/10 text-white min-h-32"></textarea>

                <button class="px-6 py-3 rounded-xl bg-indigo-500 hover:bg-indigo-600 font-bold">
                    Create Invoice
                </button>
            </form>
        </div>
    @endif
</x-app-layout>