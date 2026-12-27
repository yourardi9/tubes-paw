<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran Kos Singgahpai</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h2 { margin-bottom: 4px; }
        .meta { color: #555; margin-bottom: 12px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background-color: #f0f0f0; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Pembayaran Sewa - Kos Singgahpai</h2>
    <div class="meta">Dicetak pada: {{ now()->format('d M Y H:i') }} | Total Pemasukan Lunas: Rp {{ number_format($totalLunas, 0, ',', '.') }}</div>
    <table>
        <thead>
            <tr>
                <th class="text-center">No.</th>
                <th>Invoice</th>
                <th>Penghuni</th>
                <th>Kamar</th>
                <th>Periode</th>
                <th class="text-right">Nominal</th>
                <th>Tgl Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $index => $payment)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $payment->invoice_number }}</td>
                    <td>{{ $payment->tenant->name ?? '-' }}</td>
                    <td>{{ $payment->room->room_number ?? '-' }}</td>
                    <td>{{ $payment->formatted_billing_month }}</td>
                    <td class="text-right">{{ $payment->formatted_amount }}</td>
                    <td>{{ $payment->payment_date?->format('d M Y') ?? '-' }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $payment->status)) }}</td>
                </tr>

            @endforeach
        </tbody>
    </table>
</body>
</html>
