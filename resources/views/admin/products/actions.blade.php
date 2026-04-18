<div class="btn-group btn-group-sm" role="group">
    <a href="{{ route('admin.products.edit', $model->id) }}" class="btn btn-warning btn-sm" title="Edit">
        <i class="fas fa-pencil-alt"></i> Edit
    </a>
    <form action="{{ route('admin.products.destroy', $model->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
            <i class="fas fa-trash"></i> Hapus
        </button>
    </form>
</div>
