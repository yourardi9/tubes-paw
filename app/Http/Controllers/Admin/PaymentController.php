<?php
namespace App\Http\Controllers\Admin;
use App\Exports\PaymentsExport;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Tenant;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
class PaymentController extends Controller
{
    public function index(): View
    {
        $summary = [
            'total_paid' => Payment::where('status', 'lunas')->sum('amount'),
            'pending_verification' => Payment::where('status', 'menunggu_verifikasi')->count(),
            'unpaid' => Payment::whereIn('status', ['belum_bayar', 'ditolak'])->count(),
        ];
        return view('admin.payments.index', [
            'pageTitle' => 'Pembayaran & Tagihan Sewa',
            'summary' => $summary,
        ]);
    }

    public function getData(Request $request): JsonResponse
    {
        $payments = Payment::with(['tenant', 'room'])->select('payments.*');
        return datatables()->of($payments)
            ->addIndexColumn()
            ->addColumn('tenant_name', fn (Payment $p): string => $p->tenant->name ?? '-')
            ->addColumn('room_number', fn (Payment $p): string => $p->room->room_number ?? '-')
            ->addColumn('month_label', fn (Payment $p): string => $p->formatted_billing_month)
            ->addColumn('formatted_amount', fn (Payment $p): string => $p->formatted_amount)
            ->addColumn('status_badge', function (Payment $p): string {
                $map = [
                    'belum_bayar' => ['bg-danger', 'Belum Bayar'],
                    'menunggu_verifikasi' => ['bg-warning text-dark', 'Menunggu Verifikasi'],
                    'lunas' => ['bg-success', 'Lunas'],
                    'ditolak' => ['bg-secondary', 'Ditolak'],
                ];
                [$class, $label] = $map[$p->status] ?? ['bg-secondary', ucfirst($p->status)];
                return '<span class="badge '.$class.'">'.$label.'</span>';
            })
            ->addColumn('actions', fn (Payment $p): string => view('admin.payments.actions', compact('p'))->render())
            ->rawColumns(['status_badge', 'actions'])
            ->toJson();
    }

    public function create(): View
    {
        $tenants = Tenant::with('room')
            ->where('status', 'aktif')
            ->orderBy('name')
            ->get();
        return view('admin.payments.create', [
            'pageTitle' => 'Buat Tagihan Sewa',
            'tenants' => $tenants,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tenant_id' => ['required', 'exists:tenants,id,status,aktif'],
            'billing_month' => ['required', 'date_format:Y-m'],
            'amount' => ['required', 'integer', 'min:50000'],
            'due_date' => ['required', 'date'],
            'status' => ['required', 'in:belum_bayar,lunas'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string'],
        ]);
        $tenant = Tenant::with('room')->findOrFail($validated['tenant_id']);
        if (Payment::where('tenant_id', $tenant->id)->where('billing_month', $validated['billing_month'])->exists()) {
            Alert::warning('Tagihan Sudah Ada', 'Penghuni ini sudah memiliki tagihan untuk bulan tersebut.');
            return back()->withInput();
        }
        $proofPath = null;
        if ($request->hasFile('proof_image')) {
            $proofPath = $request->file('proof_image')->store('payment_proofs', 'public');
        }
        $ym = str_replace('-', '', $validated['billing_month']);
        $isPaid = $validated['status'] === 'lunas';
        Payment::create([
            'invoice_number' => 'INV-'.$ym.'-'.strtoupper(Str::random(4)),
            'tenant_id' => $tenant->id,
            'room_id' => $tenant->room_id,
            'billing_month' => $validated['billing_month'],
            'amount' => $validated['amount'],
            'due_date' => $validated['due_date'],
            'payment_date' => $isPaid ? now()->toDateString() : null,
            'payment_method' => $validated['payment_method'] ?? ($isPaid ? 'Tunai' : null),
            'proof_image' => $proofPath,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
            'verified_by' => $isPaid ? $request->user()->id : null,
            'verified_at' => $isPaid ? now() : null,
        ]);
        Alert::success('Berhasil', 'Tagihan sewa berhasil dibuat.');
        return redirect()->route('admin.payments.index');
    }
    /**
      * Generate monthly invoices for all active tenants in a given billing month.
      */
    public function generateMonthly(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'billing_month' => ['required', 'date_format:Y-m'],
        ]);
        $billingMonth = $validated['billing_month'];
        $monthStart = Carbon::createFromFormat('!Y-m', $billingMonth);
        $dueDate = $monthStart->copy()->addDays(9);
        $ym = $monthStart->format('Ym');
        $activeTenants = Tenant::with('room')->where('status', 'aktif')->get();
        $created = 0;
        foreach ($activeTenants as $tenant) {
            if (! $tenant->room) {
                continue;
            }
            $exists = Payment::where('tenant_id', $tenant->id)
                ->where('billing_month', $billingMonth)
                ->exists();
            if (! $exists) {
                Payment::create([
                    'invoice_number' => 'INV-'.$ym.'-'.strtoupper(Str::random(4)),
                    'tenant_id' => $tenant->id,
                    'room_id' => $tenant->room_id,
                    'billing_month' => $billingMonth,
                    'amount' => $tenant->room->price,
                    'due_date' => $dueDate,
                    'status' => 'belum_bayar',
                ]);
                $created++;
            }
        }
        Alert::success('Generate Selesai', "{$created} tagihan baru dibuat untuk periode {$monthStart->locale('id')->translatedFormat('F Y')}.");
        return redirect()->route('admin.payments.index');
    }

    public function show(Payment $payment): View
    {
        $payment->load(['tenant', 'room.roomType', 'verifier']);
        return view('admin.payments.show', [
            'pageTitle' => 'Detail Pembayaran '.$payment->invoice_number,
            'payment' => $payment,
        ]);
    }

    public function verify(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->status === 'lunas') {
            Alert::info('Sudah Lunas', 'Tagihan ini sudah berstatus Lunas.');
            return back();
        }
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);
        if ($validated['action'] === 'approve') {
            $payment->update([
                'status' => 'lunas',
                'payment_date' => $payment->payment_date ?? now()->toDateString(),
                'payment_method' => ($validated['payment_method'] ?? null) ?: ($payment->payment_method ?: 'Transfer Bank'),
                'notes' => $validated['notes'] ?? $payment->notes,
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);
            Alert::success('Terverifikasi Lunas', "Tagihan {$payment->invoice_number} ditandai Lunas.");
        } else {
            $payment->update([
                'status' => 'ditolak',
                'notes' => ($validated['notes'] ?? null) ?: 'Bukti transfer ditolak oleh admin. Silakan unggah ulang.',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);
            Alert::info('Bukti Ditolak', "Tagihan {$payment->invoice_number} ditolak. Penghuni dapat mengunggah ulang bukti transfer.");
        }
        return redirect()->route('admin.payments.show', $payment);
    }

    public function uploadProof(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->status === 'lunas') {
            Alert::info('Sudah Lunas', 'Tagihan ini sudah berstatus Lunas.');
            return back();
        }
        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'max:50'],
            'payment_date' => ['required', 'date'],
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);
        if ($payment->proof_image) {
            Storage::disk('public')->delete($payment->proof_image);
        }
        $path = $request->file('proof_image')->store('payment_proofs', 'public');
        $payment->update([
            'payment_method' => $validated['payment_method'],
            'payment_date' => $validated['payment_date'],
            'proof_image' => $path,
            'status' => 'lunas',
            'notes' => $validated['notes'] ?? $payment->notes,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);
        Alert::success('Berhasil', 'Bukti transfer diunggah dan pembayaran ditandai Lunas.');
        return redirect()->route('admin.payments.show', $payment);
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        if ($payment->status === 'lunas') {
            Alert::warning('Tidak Dapat Dihapus', 'Tagihan lunas disimpan sebagai riwayat pemasukan.');
            return back();
        }
        if ($payment->proof_image) {
            Storage::disk('public')->delete($payment->proof_image);
        }
        $payment->delete();
        Alert::success('Berhasil', 'Data pembayaran berhasil dihapus.');
        return redirect()->route('admin.payments.index');
    }

    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(new PaymentsExport, 'laporan-pembayaran-kos.xlsx');
    }

    public function exportPdf(): Response
    {
        $payments = Payment::with(['tenant', 'room'])->orderByDesc('billing_month')->get();
        $totalLunas = $payments->where('status', 'lunas')->sum('amount');
        $pdf = Pdf::loadView('admin.payments.export_pdf', [
            'payments' => $payments,
            'totalLunas' => $totalLunas,
        ]);

        return $pdf->download('laporan-pembayaran-kos.pdf');
    }
}
