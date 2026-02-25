@extends('layouts.siswa')
@section('content')

<h4 class="fw-bold mb-4">
    <i class="bi bi-house"></i> Dashboard
</h4>

<!-- Selamat Datang -->
<div class="alert alert-primary d-flex align-items-center mb-4">
    <i class="bi bi-person-circle fs-4 me-2"></i>
    <div>
        Selamat datang, <strong>{{ session('siswa')['nama_siswa'] }}</strong>! 
        &nbsp;|&nbsp; Kelas: <strong>{{ session('siswa')['kelas'] }}</strong>
    </div>
</div>

<!-- Statistik -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fs-3 fw-bold">{{ $total_pengaduan }}</div>
                        <small>Total Pengaduan</small>
                    </div>
                    <i class="bi bi-chat-dots fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fs-3 fw-bold">{{ $menunggu }}</div>
                        <small>Menunggu</small>
                    </div>
                    <i class="bi bi-clock fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fs-3 fw-bold">{{ $diproses }}</div>
                        <small>Diproses</small>
                    </div>
                    <i class="bi bi-gear fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fs-3 fw-bold">{{ $selesai }}</div>
                        <small>Selesai</small>
                    </div>
                    <i class="bi bi-check-circle fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notifikasi Belum Dibaca -->
@if($notif_belum_dibaca > 0)
<div class="alert alert-warning d-flex justify-content-between align-items-center mb-4">
    <div>
        <i class="bi bi-bell-fill me-2"></i>
        Kamu punya <strong>{{ $notif_belum_dibaca }}</strong> notifikasi belum dibaca.
    </div>
    <a href="{{ route('siswa.notifikasi.index') }}" class="btn btn-warning btn-sm">
        Lihat Notifikasi
    </a>
</div>
@endif

<!-- Pengaduan Terbaru -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-clock-history me-1"></i> Pengaduan Terbaru</span>
        <a href="{{ route('siswa.pengaduan.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus"></i> Buat Pengaduan
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduan_terbaru as $p)
                <tr>
                    <td>{{ $p->tanggal_pengaduan }}</td>
                    <td>{{ Str::limit($p->judul_pengaduan, 35) }}</td>
                    <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
                    <td>
                        @php
                            $badge = [
                                'menunggu' => 'warning',
                                'diproses' => 'info',
                                'selesai'  => 'success',
                                'ditolak'  => 'danger'
                            ];
                        @endphp
                        <span class="badge bg-{{ $badge[$p->status] ?? 'secondary' }}">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('siswa.pengaduan.show', $p->id_pengaduan) }}"
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Belum ada pengaduan.
                        <a href="{{ route('siswa.pengaduan.create') }}">Buat sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(count($pengaduan_terbaru) > 0)
    <div class="card-footer text-end">
        <a href="{{ route('siswa.pengaduan.index') }}" class="btn btn-sm btn-outline-secondary">
            Lihat Semua →
        </a>
    </div>
    @endif
</div>

@endsection