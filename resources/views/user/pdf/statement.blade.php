<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #334155; line-height: 1.4; margin: 0; padding: 20px; }
        .header { border-bottom: 2px solid #e2e8f0; padding-bottom: 20px; margin-bottom: 30px; }
        .summary-grid { width: 100%; margin-bottom: 30px; background: #f8fafc; border-radius: 12px; padding: 20px; border: 1px solid #e2e8f0; }
        .label { font-size: 9px; font-weight: bold; text-transform: uppercase; color: #64748b; margin-bottom: 5px; }
        .value { font-size: 16px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 10px; text-transform: uppercase; color: #94a3b8; padding: 12px; border-bottom: 2px solid #f1f5f9; }
        td { padding: 12px; font-size: 11px; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
        .text-rose { color: #e11d48; }
        .text-emerald { color: #059669; }
        .footer { margin-top: 40px; text-align: center; font-size: 9px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin: 0; font-size: 22px;">{{ $title }}</h1>
        <p style="margin: 5px 0 0; color: #64748b;">Statement Period: {{ $subTitle }}</p>
    </div>

    {{-- Monthly Performance Summary --}}
    <table class="summary-grid">
        <tr>
            <td>
                <div class="label">Total Deposits</div>
                <div class="value text-emerald">+${{ number_format($summary['deposits'], 2) }}</div>
            </td>
            <td>
                <div class="label">Interest Earned</div>
                <div class="value text-emerald">+${{ number_format($summary['interest'], 2) }}</div>
            </td>
            <td>
                <div class="label">Withdrawals</div>
                <div class="value text-rose">-${{ number_format($summary['withdrawals'], 2) }}</div>
            </td>
            <td>
                <div class="label">Fees Paid</div>
                <div class="value text-rose">-${{ number_format($summary['fees'], 2) }}</div>
            </td>
        </tr>
    </table>

    {{-- Transaction Detailed Table --}}
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Details (From/To)</th>
                <th>Reference</th>
                <th style="text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
            <tr>
                <td style="width: 15%;">{{ $transaction->created_at->format('M d, Y') }}</td>
                <td style="width: 50%;">
                    <div style="font-weight: bold; font-size: 12px;">{{ $transaction->description }}</div>
                    <div style="font-size: 9px; color: #64748b;">
                        @if($transaction->type == 'deposit')
                            From: {{ $transaction->source_bank }} ({{ $transaction->source_account }})
                        @elseif($transaction->type == 'withdrawal')
                            To: {{ $transaction->target_bank }} ({{ $transaction->target_account }})
                        @endif
                    </div>
                </td>
                <td style="font-family: monospace; font-size: 10px;">{{ $transaction->reference }}</td>
                <td style="text-align: right; font-weight: bold;" class="{{ in_array($transaction->type, ['withdrawal', 'fee']) ? 'text-rose' : 'text-emerald' }}">
                    {{ in_array($transaction->type, ['withdrawal', 'fee']) ? '-' : '+' }}
                    ${{ number_format($transaction->amount, 2) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>This statement is an official record of your account activity. Net Change for Period: ${{ number_format($summary['net'], 2) }}</p>
    </div>
</body>
</html>