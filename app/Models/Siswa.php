<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Siswa extends Authenticatable
{
    protected $table = 'siswas';
    protected $primaryKey = 'id_siswa';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id_siswa', 'nama_siswa', 'kelas', 'username', 'password'];
    protected $hidden = ['password'];

    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class, 'id_siswa', 'id_siswa');
    }

    public function notifikasis()
    {
        return $this->hasMany(Notifikasi::class, 'id_siswa', 'id_siswa');
    }
}