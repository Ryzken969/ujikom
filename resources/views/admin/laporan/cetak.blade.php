<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none; } }
    </style>
</head>
<body class="p-4">
    <div class="text-center mb-4">
        <h4 class="fw-bold">LAPORAN PENGADUAN SARANA SEKOLAH</h4>
        <p class="text-muted">Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table class="table table-bordered table-sm">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Judul</th>
                <th>Siswa</th>
                <th>Kategori</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengaduans as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->tanggal_pengaduan }}</td>
                <td>{{ $p->judul_pengaduan }}</td>
                <td>{{ $p->siswa->nama_siswa ?? '-' }}</td>
                <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
                <td>{{ ucfirst($p->status) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="no-print mt-3">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Print
        </button>
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</body>
</html>