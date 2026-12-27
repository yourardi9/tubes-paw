<div class="d-flex gap-1">
    <a href="{{ route('admin.payments.show', $p) }}" class="btn btn-outline-primary btn-sm" title="Detail & Verifikasi Bukti">
        <i class="bi bi-eye"></i>
    </a>
    <form action="{{ route('admin.payments.destroy', $p) }}" method="POST"
        data-confirm-delete data-confirm-title="Hapus tagihan {{ $p->invoice_number }}?">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
            <i class="bi bi-trash"></i>
        /Users/apple/Documents/Kuliah/Sem3/PAW/Tubes/bagian-tagihan-laporan/resources/views/admin/payments/index.blade.php</button>
    </form>
</div>
