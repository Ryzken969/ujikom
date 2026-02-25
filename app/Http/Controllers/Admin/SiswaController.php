<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::latest()->paginate(10);
        return view('admin.siswa.index', compact('siswas'));
    }

    public function create()
    {
        return view('admin.siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_siswa' => 'required|string|max:100',
            'kelas'      => 'required|string|max:20',
            'username'   => 'required|string|unique:siswas,username',
            'password'   => 'required|min:6',
        ]);

        Siswa::create([
            'id_siswa'   => 'SIS' . date('YmdHis'),
            'nama_siswa' => $request->nama_siswa,
            'kelas'      => $request->kelas,
            'username'   => $request->username,
            'password'   => Hash::make($request->password),
        ]);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('admin.siswa.edit', compact('siswa'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $request->validate([
            'nama_siswa' => 'required|string|max:100',
            'kelas'      => 'required|string|max:20',
            'username'   => 'required|string|unique:siswas,username,' . $id . ',id_siswa',
        ]);

        $data = [
            'nama_siswa' => $request->nama_siswa,
            'kelas'      => $request->kelas,
            'username'   => $request->username,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $siswa->update($data);
        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diupdate!');
    }

    public function destroy($id)
    {
        Siswa::findOrFail($id)->delete();
        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}