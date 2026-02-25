@extends('layouts.siswa')
@section('content')

<h4 class="fw-bold mb-4">
    <i class="bi bi-bell me-1"></i> Notifikasi
</h4>

<div class="card">
    <div class="card-body p-0">
        @forelse($notifikasis as $n)
        <div class="d-flex align-items-start p-3 border-bottom {{ $n->sudah_dibaca ? '' : 'bg-light' }}">
            <div class="me-3 mt-1">
                @if($n->sudah_dibaca)
                    <i class="bi bi-bell text-muted fs-5"></i>
                @else
                    <i class="bi bi-bell-fill text-warning fs-5"></i>
                @endif
            </div>
            <div class="flex-grow-1">
                <p class="mb-1 {{ $n->sudah_dibaca ? 'text-muted' : 'fw-semibold' }}">
                    {{ $n->pesan }}
                </p>
                <small class="text-muted">
                    <i class="bi bi-calendar me-1"></i>{{ $n->tanggal }}
                </small>
            </div>
            @if(!$n->sudah_dibaca)
            <span class="badge bg-warning text-dark ms-2">Baru</span>
            @endif
        </div>
        @empty
        <div class="text-center text-muted py-5">
            <i class="bi bi-bell-slash fs-1 d-block mb-2"></i>
            Belum ada notifikasi
        </div>
        @endforelse
    </div>
    @if($notifikasis->hasPages())
    <div class="card-footer">
        {{ $notifikasis->links() }}
    </div>
    @endif
</div>

@endsection