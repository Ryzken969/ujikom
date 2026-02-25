@extends('layouts.siswa')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-chat-dots me-1"></i> Riwayat Pengaduan Saya
    </h4>
    <a href="{{ route('siswa.pengaduan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus"></i> Buat Pengaduan
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $i => $p)
                <tr>
                    <td>{{ $pengaduans->firstItem() + $i }}</td>
                    <td>{{ $p->tanggal_pengaduan }}</td>
                    <td>{{ Str::limit($p->judul_pengaduan, 40) }}</td>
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
                    <td class="d-flex gap-1">
                        <a href="{{ route('siswa.pengaduan.show', $p->id_pengaduan) }}"
                           class="btn btn-sm btn-outline-primary" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>
                        @if($p->status == 'menunggu')
                        <a href="{{ route('siswa.pengaduan.edit', $p->id_pengaduan) }}"
                           class="btn btn-sm btn-outline-warning" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        Belum ada pengaduan.
                        <a href="{{ route('siswa.pengaduan.create') }}">Buat sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pengaduans->hasPages())
    <div class="card-footer">
        {{ $pengaduans->links() }}
    </div>
    @endif
</div>

@endsection