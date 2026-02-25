<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;

class SiswaAuthController extends Controller
{
    public function showLogin()
    {
        if (session('siswa')) return redirect()->route('siswa.dashboard');
        return view('siswa.auth.login');
    }

    public function showRegister()
    {
        return view('siswa.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_siswa' => 'required|string|max:100',
            'kelas'      => 'required|string|max:20',
            'username'   => 'required|string|unique:siswas,username',
            'password'   => 'required|min:6|confirmed',
        ]);

        $idSiswa = 'SIS' . date('YmdHis') . rand(100, 999);

        Siswa::create([
            'id_siswa'   => $idSiswa,
            'nama_siswa' => $request->nama_siswa,
            'kelas'      => $request->kelas,
            'username'   => $request->username,
            'password'   => Hash::make($request->password),
        ]);

        return redirect()->route('siswa.login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $siswa = Siswa::where('username', $request->username)->first();

        if ($siswa && Hash::check($request->password, $siswa->password)) {
            session(['siswa' => $siswa->toArray()]);
            return redirect()->route('siswa.dashboard');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function logout()
    {
        session()->forget('siswa');
        return redirect()->route('siswa.login');
    }
}