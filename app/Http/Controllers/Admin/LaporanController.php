<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::with(['siswa', 'kategori']);

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->tanggal_dari) {
            $query->whereDate('tanggal_pengaduan', '>=', $request->tanggal_dari);
        }
        if ($request->tanggal_sampai) {
            $query->whereDate('tanggal_pengaduan', '<=', $request->tanggal_sampai);
        }

        $pengaduans = $query->latest()->get();
        return view('admin.laporan.index', compact('pengaduans'));
    }

    public function cetak(Request $request)
    {
        $query = Pengaduan::with(['siswa', 'kategori', 'tanggapans']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $pengaduans = $query->latest()->get();
        return view('admin.laporan.cetak', compact('pengaduans'));
    }
}