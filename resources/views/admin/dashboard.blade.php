@extends('layouts.admin')
@section('content')
<h4 class="fw-bold mb-4">Dashboard Admin</h4>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="fs-4 fw-bold">{{ $total_pengaduan }}</div><small>Total Pengaduan</small></div>
                    <i class="bi bi-chat-dots fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="fs-4 fw-bold">{{ $menunggu }}</div><small>Menunggu</small></div>
                    <i class="bi bi-clock fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="fs-4 fw-bold">{{ $diproses }}</div><small>Diproses</small></div>
                    <i class="bi bi-gear fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="fs-4 fw-bold">{{ $selesai }}</div><small>Selesai</small></div>
                    <i class="bi bi-check-circle fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header fw-semibold">Pengaduan Terbaru</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Tanggal</th><th>Judul</th><th>Siswa</th><th>Kategori</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($pengaduan_terbaru as $p)
                        <tr>
                            <td>{{ $p->tanggal_pengaduan }}</td>
                            <td>{{ Str::limit($p->judul_pengaduan, 30) }}</td>
                            <td>{{ $p->siswa->nama_siswa ?? '-' }}</td>
                            <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
                            <td>
                                @php
                                    $badge = ['menunggu'=>'warning','diproses'=>'info','selesai'=>'success','ditolak'=>'danger'];
                                @endphp
                                <span class="badge bg-{{ $badge[$p->status] ?? 'secondary' }}">{{ ucfirst($p->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada pengaduan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header fw-semibold">Statistik</div>
            <div class="card-body">
                <p class="mb-2">Total Siswa: <span class="fw-bold text-primary">{{ $total_siswa }}</span></p>
                <p class="mb-2">Total Kategori: <span class="fw-bold text-info">{{ $total_kategori }}</span></p>
                <p class="mb-2">Ditolak: <span class="fw-bold text-danger">{{ $ditolak }}</span></p>
            </div>
        </div>
    </div>
</div>
@endsection