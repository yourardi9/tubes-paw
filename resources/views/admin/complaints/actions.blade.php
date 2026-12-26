<div class="d-flex gap-1">
    <a href="{{ route('admin.complaints.show', $c) }}"
       class="btn btn-outline-primary btn-sm"
       title="Detail & Update Status">
        <i class="bi bi-eye"></i>
    </a>

    <form action="{{ route('admin.complaints.destroy', $c) }}"
          method="POST"
          onsubmit="return confirm('Hapus tiket keluhan {{ $c->ticket_number }}?')">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-outline-danger btn-sm"
                title="Hapus">
            <i class="bi bi-trash"></i>
        </button>
    </form>
</div>
