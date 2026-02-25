@extends('layouts.admin')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold">Detail Pengaduan</h4>
    <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="fw-bold">{{ $pengaduan->judul_pengaduan }}</h5>
                <p class="text-muted small">{{ $pengaduan->tanggal_pengaduan }} | {{ $pengaduan->siswa->nama_siswa }} ({{ $pengaduan->siswa->kelas }}) | Kategori: {{ $pengaduan->kategori->nama_kategori }}</p>
                <hr>
                <p>{{ $pengaduan->isi_pengaduan }}</p>
                @if($pengaduan->foto)
                    <img src="{{ asset('storage/' . $pengaduan->foto) }}" class="img-fluid rounded" style="max-height:300px">
                @endif
            </div>
        </div>

        <!-- Tanggapan -->
        <div class="card mb-3">
            <div class="card-header fw-semibold">Tanggapan Admin</div>
            <div class="card-body">
                @forelse($pengaduan->tanggapans as $t)
                    <div class="border rounded p-3 mb-2 bg-light">
                        <p class="mb-1">{{ $t->isi_tanggapan }}</p>
                        <small class="text-muted">{{ $t->admin->nama_admin ?? 'Admin' }} - {{ $t->tanggal_tanggapan }}</small>
                    </div>
                @empty
                    <p class="text-muted">Belum ada tanggapan</p>
                @endforelse

                <form action="{{ route('admin.pengaduan.tanggapan', $pengaduan->id_pengaduan) }}" method="POST" class="mt-3">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Berikan Tanggapan</label>
                        <textarea name="isi_tanggapan" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Kirim Tanggapan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header fw-semibold">Ubah Status</div>
            <div class="card-body">
                <form action="{{ route('admin.pengaduan.status', $pengaduan->id_pengaduan) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Status Saat Ini</label>
                        @php $badge = ['menunggu'=>'warning','diproses'=>'info','selesai'=>'success','ditolak'=>'danger']; @endphp
                        <div><span class="badge bg-{{ $badge[$pengaduan->status] ?? 'secondary' }} fs-6">{{ ucfirst($pengaduan->status) }}</span></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ubah ke Status</label>
                        <select name="status" class="form-select">
                            <option value="menunggu" {{ $pengaduan->status=='menunggu'?'selected':'' }}>Menunggu</option>
                            <option value="diproses" {{ $pengaduan->status=='diproses'?'selected':'' }}>Diproses</option>
                            <option value="selesai" {{ $pengaduan->status=='selesai'?'selected':'' }}>Selesai</option>
                            <option value="ditolak" {{ $pengaduan->status=='ditolak'?'selected':'' }}>Ditolak</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">Update Status</button>
                </form>
                <hr>
                <form action="{{ route('admin.pengaduan.destroy', $pengaduan->id_pengaduan) }}" method="POST" onsubmit="return confirm('Hapus pengaduan ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100 btn-sm">Hapus Pengaduan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection