<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    protected $table = 'tanggapans';
    protected $primaryKey = 'id_tanggapan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id_tanggapan', 'isi_tanggapan', 'tanggal_tanggapan', 'id_pengaduan', 'id_admin'];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class, 'id_pengaduan', 'id_pengaduan');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }
}