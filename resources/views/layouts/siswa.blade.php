<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aspirasi Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; background: #0d47a1; }
        .sidebar .nav-link { color: rgba(255,255,255,0.8); }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,0.15); border-radius: 8px; }
        .main-content { background: #f5f5f5; min-height: 100vh; }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-2 sidebar p-3">
            <div class="text-white text-center mb-4 py-3">
                <i class="bi bi-building fs-1"></i>
                <h6 class="mt-2 fw-bold">Aspirasi Sekolah</h6>
                <small class="opacity-75">{{ session('siswa')['nama_siswa'] ?? '' }}</small>
            </div>
            <nav class="nav flex-column gap-1">
                <a href="{{ route('siswa.dashboard') }}" class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house"></i> Dashboard
                </a>
                <a href="{{ route('siswa.pengaduan.index') }}" class="nav-link {{ request()->routeIs('siswa.pengaduan.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-dots"></i> Pengaduan Saya
                </a>
                <a href="{{ route('siswa.pengaduan.create') }}" class="nav-link {{ request()->routeIs('siswa.pengaduan.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i> Buat Pengaduan
                </a>
                <a href="{{ route('siswa.notifikasi.index') }}" class="nav-link {{ request()->routeIs('siswa.notifikasi.*') ? 'active' : '' }}">
                    <i class="bi bi-bell"></i> Notifikasi
                </a>
                <hr class="border-secondary">
                <form action="{{ route('siswa.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start text-danger">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </button>
                </form>
            </nav>
        </div>

        <div class="col-md-10 main-content p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>