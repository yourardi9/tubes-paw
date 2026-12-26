
<div class="d-flex gap-1">
    <a href="{{ route('admin.tenants.show', $tenant) }}"
       class="btn btn-sm btn-info text-white">
        Detail
    </a>

    <a href="{{ route('admin.tenants.edit', $tenant) }}"
       class="btn btn-sm btn-warning">
        Edit
    </a>

    @if($tenant->status === 'aktif')
        <form action="{{ route('admin.tenants.checkout', $tenant) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin melakukan checkout penghuni ini?')">
            @csrf
            <button type="submit" class="btn btn-sm btn-success">
                Checkout
            </button>
        </form>
    @endif

    <form action="{{ route('admin.tenants.destroy', $tenant) }}"
          method="POST"
          onsubmit="return confirm('Yakin ingin menghapus data penghuni ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger">
            Hapus
        </button>
    </form>
</div>
