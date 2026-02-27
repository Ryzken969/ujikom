<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['id_kategori' => 'KAT001', 'nama_kategori' => 'Fasilitas Kelas',  'keterangan' => 'Kerusakan fasilitas di dalam kelas'],
            ['id_kategori' => 'KAT002', 'nama_kategori' => 'Toilet',           'keterangan' => 'Masalah toilet sekolah'],
            ['id_kategori' => 'KAT003', 'nama_kategori' => 'Lapangan',         'keterangan' => 'Fasilitas lapangan olahraga'],
            ['id_kategori' => 'KAT004', 'nama_kategori' => 'Laboratorium',     'keterangan' => 'Peralatan laboratorium'],
            ['id_kategori' => 'KAT005', 'nama_kategori' => 'Perpustakaan',     'keterangan' => 'Fasilitas perpustakaan'],
        ];

        foreach ($kategoris as $k) {
            Kategori::create($k);
        }
    }
}