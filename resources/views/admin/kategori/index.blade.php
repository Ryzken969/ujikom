@extends('layouts.admin')
@section('content')

<h4 class="fw-bold mb-4"><i class="bi bi-tags me-1"></i> Kelola Kategori Sarana</h4>

<div class="row g-3">
    <!-- Form Tambah -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header fw-semibold">Tambah Kategori</div>
            <div class="card-body">
                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori"
                               class="form-control @error('nama_kategori') is-invalid @enderror"
                               value="{{ old('nama_kategori') }}" required>
                        @error('nama_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Tambah</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Kategori -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Keterangan</th>
                            <th>Jml Pengaduan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategoris as $i => $k)
                        <tr>
                            <td>{{ $kategoris->firstItem() + $i }}</td>
                            <td>{{ $k->nama_kategori }}</td>
                            <td>{{ $k->keterangan ?? '-' }}</td>
                            <td><span class="badge bg-primary">{{ $k->pengaduans_count }}</span></td>
                            <td class="d-flex gap-1">
                                <button class="btn btn-sm btn-outline-warning"
                                        onclick="editKategori('{{ $k->id_kategori }}', '{{ $k->nama_kategori }}', '{{ $k->keterangan }}')">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.kategori.destroy', $k->id_kategori) }}"
                                      method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada kategori</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($kategoris->hasPages())
            <div class="card-footer">{{ $kategoris->links() }}</div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEdit" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('scripts')
<script>
function editKategori(id, nama, keterangan) {
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_keterangan').value = keterangan;
    document.getElementById('formEdit').action = '/admin/kategori/' + id;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>
@endsection