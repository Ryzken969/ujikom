<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tanggapans', function (Blueprint $table) {
            $table->string('id_tanggapan')->primary();
            $table->text('isi_tanggapan');
            $table->date('tanggal_tanggapan');
            $table->string('id_pengaduan');
            $table->string('id_admin');
            $table->foreign('id_pengaduan')->references('id_pengaduan')->on('pengaduans')->onDelete('cascade');
            $table->foreign('id_admin')->references('id_admin')->on('admins');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tanggapans');
    }
};