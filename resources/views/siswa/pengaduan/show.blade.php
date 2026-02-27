@extends('layouts.siswa')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-eye me-1"></i> Detail Pengaduan
    </h4>
    <a href="{{ route('siswa.pengaduan.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <!-- Detail Pengaduan -->
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="fw-bold">{{ $pengaduan->judul_pengaduan }}</h5>
                <p class="text-muted small mb-1">
                    <i class="bi bi-calendar"></i> {{ $pengaduan->tanggal_pengaduan }}
                    &nbsp;|&nbsp;
                    <i class="bi bi-tag"></i> {{ $pengaduan->kategori->nama_kategori ?? '-' }}
                </p>
                @php
                    $badge = [
                        'menunggu' => 'warning',
                        'diproses' => 'info',
                        'selesai'  => 'success',
                        'ditolak'  => 'danger'
                    ];
                @endphp
                <span class="badge bg-{{ $badge[$pengaduan->status] ?? 'secondary' }} mb-3">
                    {{ ucfirst($pengaduan->status) }}
                </span>
                <hr>
                <p>{{ $pengaduan->isi_pengaduan }}</p>
                @if($pengaduan->foto)
                    <div class="mt-3">
                        <p class="fw-semibold">Foto Pendukung:</p>
                        <img src="{{ asset('storage/' . $pengaduan->foto) }}"
                             class="img-fluid rounded" style="max-height:300px">
                    </div>
                @endif
            </div>
        </div>

        <!-- Tanggapan Admin -->
        <div class="card">
            <div class="card-header fw-semibold">
                <i class="bi bi-chat-left-text me-1"></i> Tanggapan Admin
            </div>
            <div class="card-body">
                @forelse($pengaduan->tanggapans as $t)
                    <div class="border rounded p-3 mb-2 bg-light">
                        <p class="mb-1">{{ $t->isi_tanggapan }}</p>
                        <small class="text-muted">
                            <i class="bi bi-person"></i> {{ $t->admin->nama_admin ?? 'Admin' }}
                            &nbsp;|&nbsp;
                            <i class="bi bi-calendar"></i> {{ $t->tanggal_tanggapan }}
                        </small>
                    </div>
                @empty
                    <p class="text-muted">Belum ada tanggapan dari admin.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Info Samping -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header fw-semibold">Info Pengaduan</div>
            <div class="card-body">
                <p class="mb-2"><strong>Status:</strong><br>
                    <span class="badge bg-{{ $badge[$pengaduan->status] ?? 'secondary' }} fs-6">
                        {{ ucfirst($pengaduan->status) }}
                    </span>
                </p>
                <p class="mb-2"><strong>Kategori:</strong><br>
                    {{ $pengaduan->kategori->nama_kategori ?? '-' }}
                </p>
                <p class="mb-2"><strong>Tanggal:</strong><br>
                    {{ $pengaduan->tanggal_pengaduan }}
                </p>
                @if($pengaduan->status == 'menunggu')
                <hr>
                <a href="{{ route('siswa.pengaduan.edit', $pengaduan->id_pengaduan) }}"
                   class="btn btn-warning w-100 btn-sm">
                    <i class="bi bi-pencil"></i> Edit Pengaduan
                </a>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection