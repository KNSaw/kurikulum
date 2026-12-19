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
        Schema::create('tr_notifikasi', function (Blueprint $table) {
            $table->id('ID_NOTIFIKASI');
            $table->string('NIP_PENERIMA', 30);
            $table->string('JUDUL_NOTIF');
            $table->text('PESAN_NOTIF');
            $table->boolean('IS_READ')->default(false);
            $table->timestamp('TGL_NOTIF')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tr_notifikasi');
    }
};
