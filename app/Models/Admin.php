<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admins';
    protected $primaryKey = 'id_admin';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id_admin', 'username', 'password', 'nama_admin'];
    protected $hidden = ['password'];

    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class, 'id_admin', 'id_admin');
    }

    public function tanggapans()
    {
        return $this->hasMany(Tanggapan::class, 'id_admin', 'id_admin');
    }
}