<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Tanggapan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index()
    {
        $pengaduans = Pengaduan::with(['siswa', 'kategori'])->latest()->paginate(10);
        return view('admin.pengaduan.index', compact('pengaduans'));
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::with(['siswa', 'kategori', 'tanggapans.admin'])->findOrFail($id);
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $adminId = session('admin')['id_admin'];
        $pengaduan->update([
            'status'   => $request->status,
            'id_admin' => $adminId,
        ]);

        // Kirim notifikasi ke siswa
        Notifikasi::create([
            'id_notifikasi' => 'NOT' . date('YmdHis') . rand(100, 999),
            'pesan'         => 'Status pengaduan "' . $pengaduan->judul_pengaduan . '" telah diubah menjadi ' . $request->status,
            'tanggal'       => now()->toDateString(),
            'id_siswa'      => $pengaduan->id_siswa,
        ]);

        return back()->with('success', 'Status pengaduan berhasil diubah!');
    }

    public function berikanTanggapan(Request $request, $id)
    {
        $request->validate([
            'isi_tanggapan' => 'required|string',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $adminId = session('admin')['id_admin'];

        Tanggapan::create([
            'id_tanggapan'    => 'TNG' . date('YmdHis') . rand(100, 999),
            'isi_tanggapan'   => $request->isi_tanggapan,
            'tanggal_tanggapan' => now()->toDateString(),
            'id_pengaduan'    => $id,
            'id_admin'        => $adminId,
        ]);

        // Kirim notifikasi ke siswa
        Notifikasi::create([
            'id_notifikasi' => 'NOT' . date('YmdHis') . rand(100, 999),
            'pesan'         => 'Pengaduan Anda "' . $pengaduan->judul_pengaduan . '" telah mendapat tanggapan dari admin.',
            'tanggal'       => now()->toDateString(),
            'id_siswa'      => $pengaduan->id_siswa,
        ]);

        return back()->with('success', 'Tanggapan berhasil dikirim!');
    }

    public function destroy($id)
    {
        Pengaduan::findOrFail($id)->delete();
        return redirect()->route('admin.pengaduan.index')->with('success', 'Laporan berhasil dihapus!');
    }
}