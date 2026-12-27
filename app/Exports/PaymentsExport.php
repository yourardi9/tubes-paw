<?php

namespace App\Exports;
use App\Models\Payment;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PaymentsExport implements FromView, ShouldAutoSize, WithStyles
{
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
    
    public function view(): View
    {
        return view('admin.payments.export_excel', [
            'payments' => Payment::with(['tenant', 'room'])->orderByDesc('billing_month')->get(),
        ]);
    }
}

