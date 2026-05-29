@include('layouts.dashboard-start', ['title' => 'Invoices'])

<div class="max-w-7xl mx-auto space-y-6">

    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-4xl font-bold">Invoices</h1>
            <p class="text-slate-400 mt-2">Create, manage, and download invoice PDFs.</p>
        </div>

        <a href="/freelancer/invoices/create"
           class="px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 font-semibold">
            + Create Invoice
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-600 text-white p-4 rounded-2xl">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-600 text-white p-4 rounded-2xl">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-slate-900 border border-white/10 rounded-3xl overflow-hidden shadow-xl">
        <table class="w-full text-left">
            <thead class="bg-slate-950 text-slate-300">
                <tr>
                    <th class="p-4">Invoice No.</th>
                    <th class="p-4">Project</th>
                    <th class="p-4">Client</th>
                    <th class="p-4">Amount</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Due Date</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($invoices as $invoice)
                    <tr class="border-t border-white/10">
                        <td class="p-4 font-semibold">
                            {{ $invoice->invoice_number }}
                        </td>

                        <td class="p-4 text-slate-300">
                            {{ $invoice->project->title ?? '-' }}
                        </td>

                        <td class="p-4 text-slate-300">
                            {{ $invoice->client->name ?? '-' }}
                        </td>

                        <td class="p-4 text-slate-300">
                            ₹{{ number_format($invoice->amount, 2) }}
                        </td>

                        <td class="p-4">
                            @if($invoice->status === 'paid')
                                <span class="px-3 py-1 rounded-full text-xs bg-green-600/20 text-green-400">
                                    Paid
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs bg-yellow-500/20 text-yellow-400">
                                    Pending
                                </span>
                            @endif
                        </td>

                        <td class="p-4 text-slate-300">
                            {{ $invoice->due_date ?? '-' }}
                        </td>

                        <td class="p-4">
                            <div class="flex gap-2">
                                <a href="/freelancer/invoices/{{ $invoice->id }}/download"
                                   class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-sm font-semibold">
                                    PDF
                                </a>

                                <form method="POST" action="/freelancer/invoices/{{ $invoice->id }}/delete">
                                    @csrf
                                    <button onclick="return confirm('Delete this invoice?')"
                                            class="px-4 py-2 rounded-xl bg-red-600/20 text-red-300 text-sm">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400">
                            No invoices created yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@include('layouts.dashboard-end')