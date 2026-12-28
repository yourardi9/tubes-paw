<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>No. Invoice</th>
            <th>Nama Penghuni</th>
            <th>Kamar</th>
            <th>Periode</th>
            <th>Nominal</th>
            <th>Tanggal Bayar</th>
            <th>Metode</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($payments as $index => $payment)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $payment->invoice_number }}</td>
                <td>{{ $payment->tenant->name ?? '-' }}</td>
                <td>{{ $payment->room->room_number ?? '-' }}</td>
                <td>{{ $payment->billing_month }}</td>
                <td>{{ $payment->amount }}</td>
                <td>{{ $payment->payment_date?->format('Y-m-d') ?? '-' }}</td>
                <td>{{ $payment->payment_method ?? '-' }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $payment->status)) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
