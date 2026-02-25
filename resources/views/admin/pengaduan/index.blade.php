@extends('layouts.admin')
@section('content')

<h4 class="fw-bold mb-4"><i class="bi bi-chat-dots me-1"></i> Daftar Pengaduan</h4>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Judul</th>
                    <th>Siswa</th>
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
                    <td>{{ Str::limit($p->judul_pengaduan, 30) }}</td>
                    <td>{{ $p->siswa->nama_siswa ?? '-' }}</td>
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
                        <a href="{{ route('admin.pengaduan.show', $p->id_pengaduan) }}"
                           class="btn btn-sm btn-outline-primary" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>
                        <form action="{{ route('admin.pengaduan.destroy', $p->id_pengaduan) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus pengaduan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada pengaduan</td>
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