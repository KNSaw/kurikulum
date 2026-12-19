<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresensiSiswa extends Model
{
    // nama tabel di database
    protected $table = 'presensi_siswa';

    // primary key tabel
    protected $primaryKey = 'ID_PRESENSI_SISWA';
    public $incrementing = true;
    protected $keyType = 'int';

    // tabel ini tidak memakai created_at dan updated_at
    public $timestamps = false;

    // kolom yang boleh diisi mass assignment
    protected $fillable = [
    'ID_TR_JADWAL',
    'ID_SISWA_KELAS',
    'STATUS_PRESENSI_SISWA',
];

    // relasi ke tabel jadwal
    public function jadwal()
    {
        return $this->belongsTo(TrJadwal::class, 'ID_TR_JADWAL', 'ID_TR_JADWAL');
    }

    // relasi ke tabel siswa_kelas
    // ini dipakai agar presensi bisa menelusuri data siswa
    public function siswaKelas()
    {
        return $this->belongsTo(SiswaKelas::class, 'ID_SISWA_KELAS', 'ID_SISWA_KELAS');
    }

    // helper untuk mengubah kode status menjadi label yang lebih ramah dibaca
    public function statusLabel(): string
    {
        return match (strtoupper((string) $this->STATUS_PRESENSI_SISWA)) {
            'H' => 'Hadir',
            'S' => 'Sakit',
            'I' => 'Izin',
            'A' => 'Alpha',
            default => (string) $this->STATUS_PRESENSI_SISWA,
        };
    }
}
