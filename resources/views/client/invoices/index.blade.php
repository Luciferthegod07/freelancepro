@include('layouts.dashboard-start', ['title' => 'My Invoices'])

<div class="max-w-7xl mx-auto space-y-6">

    <div>
        <h1 class="text-4xl font-bold">
            My Invoices
        </h1>

        <p class="text-slate-400 mt-2">
            View, download, and manage invoices from freelancers.
        </p>
    </div>

    @if(session('success'))
        <div class="bg-green-600 text-white p-4 rounded-2xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-slate-900 border border-white/10 rounded-3xl overflow-hidden shadow-xl">

        <table class="w-full text-left">

            <thead class="bg-slate-950 text-slate-300">
                <tr>
                    <th class="p-4">Invoice No.</th>
                    <th class="p-4">Project</th>
                    <th class="p-4">Freelancer</th>
                    <th class="p-4">Amount</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Due Date</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($invoices as $invoice)

                    @php
                        $freelancer = \App\Models\User::find($invoice->user_id);
                    @endphp

                    <tr class="border-t border-white/10">

                        <td class="p-4 font-semibold">
                            {{ $invoice->invoice_number }}
                        </td>

                        <td class="p-4 text-slate-300">
                            {{ $invoice->project->title ?? '-' }}
                        </td>

                        <td class="p-4 text-slate-300">
                            {{ $freelancer->name ?? 'Freelancer' }}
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
                            {{ $invoice->due_date
                                ? \Carbon\Carbon::parse($invoice->due_date)->format('d M Y')
                                : '-' }}
                        </td>

                        <td class="p-4">

                            <div class="flex gap-2">

                                <a href="/client/invoices/{{ $invoice->id }}/download"
                                   class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-sm font-semibold">
                                    PDF
                                </a>

                                @if($invoice->status !== 'paid')

                                    <form method="POST"
                                          action="/client/invoices/{{ $invoice->id }}/paid">
                                        @csrf

                                        <button type="submit"
                                                class="px-4 py-2 rounded-xl bg-green-600 hover:bg-green-700 text-sm font-semibold">
                                            Mark Paid
                                        </button>

                                    </form>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7"
                            class="p-10 text-center text-slate-400">

                            <h2 class="text-2xl font-bold mb-3">
                                No Invoices Yet
                            </h2>

                            <p>
                                Completed project invoices will appear here.
                            </p>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@include('layouts.dashboard-end')