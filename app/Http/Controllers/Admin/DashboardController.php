<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Siswa;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_pengaduan' => Pengaduan::count(),
            'menunggu'        => Pengaduan::where('status', 'menunggu')->count(),
            'diproses'        => Pengaduan::where('status', 'diproses')->count(),
            'selesai'         => Pengaduan::where('status', 'selesai')->count(),
            'ditolak'         => Pengaduan::where('status', 'ditolak')->count(),
            'total_siswa'     => Siswa::count(),
            'total_kategori'  => Kategori::count(),
            'pengaduan_terbaru' => Pengaduan::with(['siswa', 'kategori'])->latest()->take(5)->get(),
        ];

        return view('admin.dashboard', $data);
    }
}