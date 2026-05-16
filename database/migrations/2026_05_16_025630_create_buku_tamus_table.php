<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('buku_tamus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama_lengkap');
            $table->string('nik')->unique();
            $table->string('instansi');
            $table->string('jabatan');
            $table->string('no_hp');
            $table->string('email');
            $table->text('alamat');
            $table->text('tujuan_kunjungan');
            $table->string('bertemu_dengan');
            $table->text('keperluan');
            $table->enum('prioritas', ['biasa', 'penting', 'sangat penting'])->default('biasa');
            $table->date('tanggal_kunjungan');
            $table->time('jam_kunjungan')->nullable();
            $table->enum('status', ['menunggu', 'diproses', 'diterima', 'disposisi', 'selesai', 'ditolak'])->default('menunggu');
            $table->text('catatan')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku_tamus');
    }
};
