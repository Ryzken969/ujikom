<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;

class NotifikasiController extends Controller
{
    public function index()
    {
        $siswaId = session('siswa')['id_siswa'];
        $notifikasis = Notifikasi::where('id_siswa', $siswaId)->latest()->paginate(10);

        // Tandai semua sudah dibaca
        Notifikasi::where('id_siswa', $siswaId)->where('sudah_dibaca', false)->update(['sudah_dibaca' => true]);

        return view('siswa.notifikasi.index', compact('notifikasis'));
    }
}