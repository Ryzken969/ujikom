<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Notifikasi;

class DashboardController extends Controller
{
    public function index()
    {
        $siswaId = session('siswa')['id_siswa'];
        $data = [
            'total_pengaduan' => Pengaduan::where('id_siswa', $siswaId)->count(),
            'menunggu'        => Pengaduan::where('id_siswa', $siswaId)->where('status', 'menunggu')->count(),
            'diproses'        => Pengaduan::where('id_siswa', $siswaId)->where('status', 'diproses')->count(),
            'selesai'         => Pengaduan::where('id_siswa', $siswaId)->where('status', 'selesai')->count(),
            'pengaduan_terbaru' => Pengaduan::where('id_siswa', $siswaId)->with('kategori')->latest()->take(3)->get(),
            'notif_belum_dibaca' => Notifikasi::where('id_siswa', $siswaId)->where('sudah_dibaca', false)->count(),
        ];

        return view('siswa.dashboard', $data);
    }
}