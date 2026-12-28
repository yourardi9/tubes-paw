<div class="d-flex gap-1">
    <a href="{{ route('admin.rooms.show', $room) }}"
        class="btn btn-outline-primary btn-sm"
        title="Detail & Riwayat Penghuni">
        <i class="bi bi-eye"></i>
    </a>

    <a href="{{ route('admin.rooms.edit', $room) }}"
        class="btn btn-outline-dark btn-sm"
        title="Edit Kamar">
        <i class="bi bi-pencil-square"></i>
    </a>

    <form action="{{ route('admin.rooms.destroy', $room) }}"
        method="POST"
        onsubmit="return confirm('Hapus kamar {{ $room->room_number }}?')">
        @csrf
        @method('DELETE')

        <button type="submit"
            class="btn btn-outline-danger btn-sm"
            title="Hapus Kamar">
            <i class="bi bi-trash"></i>
        </button>
    </form>
</div>
