<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #111827;
            font-size: 13px;
            line-height: 1.6;
        }

        .header {
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 18px;
            margin-bottom: 28px;
        }

        .brand {
            font-size: 28px;
            font-weight: bold;
            color: #111827;
        }

        .brand span {
            color: #4f46e5;
        }

        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            text-align: right;
            color: #4f46e5;
        }

        .row {
            width: 100%;
            clear: both;
        }

        .left {
            float: left;
            width: 48%;
        }

        .right {
            float: right;
            width: 48%;
            text-align: right;
        }

        .box {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 14px;
            margin-bottom: 20px;
        }

        .label {
            color: #6b7280;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .value {
            font-weight: bold;
            margin-top: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 24px;
        }

        th {
            background: #4f46e5;
            color: white;
            text-align: left;
            padding: 12px;
        }

        td {
            border-bottom: 1px solid #e5e7eb;
            padding: 12px;
        }

        .total {
            text-align: right;
            margin-top: 24px;
            font-size: 20px;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
            color: white;
            background: {{ $invoice->status === 'paid' ? '#16a34a' : '#f59e0b' }};
        }

        .footer {
            margin-top: 50px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 12px;
            text-align: center;
        }

        .clear {
            clear: both;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="left">
            <div class="brand">
                Freelance<span>Pro</span>
            </div>
            <div class="label">Professional Freelance Marketplace</div>
        </div>

        <div class="right">
            <div class="invoice-title">INVOICE</div>
            <div class="value">{{ $invoice->invoice_number }}</div>
        </div>

        <div class="clear"></div>
    </div>

    <div class="row">
        <div class="left box">
            <div class="label">From</div>
            <div class="value">{{ $freelancer->name ?? 'Freelancer' }}</div>
            <div>{{ $freelancer->email ?? '-' }}</div>
        </div>

        <div class="right box">
            <div class="label">Bill To</div>
            <div class="value">
                {{ $clientUser->name ?? $client->name ?? 'Client' }}
            </div>
            <div>{{ $clientUser->email ?? $client->email ?? '-' }}</div>
        </div>

        <div class="clear"></div>
    </div>

    <div class="row">
        <div class="left box">
            <div class="label">Invoice Date</div>
            <div class="value">{{ $invoice->created_at->format('d M Y') }}</div>
        </div>

        <div class="right box">
            <div class="label">Due Date</div>
            <div class="value">
                {{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') : '-' }}
            </div>
        </div>

        <div class="clear"></div>
    </div>

    <div class="box">
        <div class="label">Status</div>
        <div style="margin-top: 8px;">
            <span class="status">
                {{ strtoupper($invoice->status) }}
            </span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Project</th>
                <th>Description</th>
                <th style="text-align:right;">Amount</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>{{ $project->title ?? 'Project' }}</td>
                <td>
                    {{ $project->description ?? $invoice->notes ?? 'Completed freelance work.' }}
                </td>
                <td style="text-align:right;">
                    Rs. {{ number_format($invoice->amount, 2) }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="total">
        Total: Rs. {{ number_format($invoice->amount, 2) }}
    </div>

    @if($invoice->notes)
        <div class="box" style="margin-top: 28px;">
            <div class="label">Notes</div>
            <div>{{ $invoice->notes }}</div>
        </div>
    @endif

    <div class="footer">
        This invoice was generated by FreelancePro.
    </div>

</body>
</html>