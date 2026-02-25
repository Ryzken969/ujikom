<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Kategori;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index()
    {
        $siswaId = session('siswa')['id_siswa'];
        $pengaduans = Pengaduan::where('id_siswa', $siswaId)->with('kategori')->latest()->paginate(10);
        return view('siswa.pengaduan.index', compact('pengaduans'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('siswa.pengaduan.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_pengaduan' => 'required|string|max:200',
            'isi_pengaduan'   => 'required|string',
            'id_kategori'     => 'required|exists:kategoris,id_kategori',
            'foto'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $siswaId = session('siswa')['id_siswa'];
        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pengaduan', 'public');
        }

        Pengaduan::create([
            'id_pengaduan'    => 'PGD' . date('YmdHis') . rand(100, 999),
            'tanggal_pengaduan' => now()->toDateString(),
            'judul_pengaduan' => $request->judul_pengaduan,
            'isi_pengaduan'   => $request->isi_pengaduan,
            'foto'            => $fotoPath,
            'status'          => 'menunggu',
            'id_siswa'        => $siswaId,
            'id_kategori'     => $request->id_kategori,
        ]);

        return redirect()->route('siswa.pengaduan.index')->with('success', 'Pengaduan berhasil dikirim!');
    }

    public function show($id)
    {
        $siswaId = session('siswa')['id_siswa'];
        $pengaduan = Pengaduan::where('id_siswa', $siswaId)
            ->with(['kategori', 'tanggapans.admin'])
            ->findOrFail($id);
        return view('siswa.pengaduan.show', compact('pengaduan'));
    }

    public function edit($id)
    {
        $siswaId = session('siswa')['id_siswa'];
        $pengaduan = Pengaduan::where('id_siswa', $siswaId)
            ->where('status', 'menunggu')
            ->findOrFail($id);
        $kategoris = Kategori::all();
        return view('siswa.pengaduan.edit', compact('pengaduan', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $siswaId = session('siswa')['id_siswa'];
        $pengaduan = Pengaduan::where('id_siswa', $siswaId)
            ->where('status', 'menunggu')
            ->findOrFail($id);

        $request->validate([
            'judul_pengaduan' => 'required|string|max:200',
            'isi_pengaduan'   => 'required|string',
            'id_kategori'     => 'required|exists:kategoris,id_kategori',
            'foto'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'judul_pengaduan' => $request->judul_pengaduan,
            'isi_pengaduan'   => $request->isi_pengaduan,
            'id_kategori'     => $request->id_kategori,
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pengaduan', 'public');
        }

        $pengaduan->update($data);
        return redirect()->route('siswa.pengaduan.index')->with('success', 'Pengaduan berhasil diupdate!');
    }
}