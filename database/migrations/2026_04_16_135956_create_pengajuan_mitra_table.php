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
        Schema::create('pengajuan_mitra', function (Blueprint $table) {
            // Primary Key
            $table->id('ID_PENGAJUAN'); 

            // Foreign Key ke tabel siswa (Gunakan string jika ID-nya seperti 'ADM001')
            $table->string('ID_SISWA'); 
            
            // Foreign Key ke tabel mitra_pkl
            $table->unsignedBigInteger('ID_MITRA_PKL');

            // Detail Pengajuan
            $table->enum('STATUS_PENGAJUAN', ['Pengajuan', 'Aktif', 'Tidak Relevan'])
                  ->default('Pengajuan');
            $table->text('CATATAN')->nullable();

            // Timestamps (created_at & updated_at)
            $table->timestamps();

            // Setup Foreign Key Constraints (Opsional, pastikan tabel referensinya sudah ada)
            // $table->foreign('ID_SISWA')->references('id_siswa')->on('mst_siswa')->onDelete('cascade');
            // $table->foreign('ID_MITRA_PKL')->references('ID_MITRA_PKL')->on('mitra_pkl')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_mitra');
    }
};