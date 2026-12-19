<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModulAjarSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'ID_MODUL_AJAR' => 9101,
                'ID_KKTP' => 9201,
                'KEGIATAN_AWAL' => 'Guru membuka pembelajaran aljabar dengan apersepsi soal kontekstual dan pengecekan kehadiran.',
                'KEGIATAN_INTI' => 'Siswa berlatih menyederhanakan bentuk aljabar, diskusi kelompok, dan presentasi hasil latihan.',
                'KEGIATAN_PENUTUP' => 'Refleksi konsep, penguatan rumus inti, dan penugasan latihan mandiri.',
                'LAMPIRAN_MODUL' => 'https://example.com/modul-ajar/aljabar-dasar.pdf',
            ],
            [
                'ID_MODUL_AJAR' => 9102,
                'ID_KKTP' => 9202,
                'KEGIATAN_AWAL' => 'Guru memulai kelas dengan ice breaking dan contoh dialog sapaan dalam bahasa Inggris.',
                'KEGIATAN_INTI' => 'Siswa menyusun dialog perkenalan, latihan berpasangan, lalu mempraktikkan speaking sederhana.',
                'KEGIATAN_PENUTUP' => 'Guru memberi umpan balik pronunciation dan siswa menuliskan refleksi singkat.',
                'LAMPIRAN_MODUL' => 'https://example.com/modul-ajar/greeting-introduction.pdf',
            ],
            [
                'ID_MODUL_AJAR' => 9103,
                'ID_KKTP' => 9203,
                'KEGIATAN_AWAL' => 'Guru menjelaskan tujuan eksperimen dan alat pengamatan yang akan digunakan siswa.',
                'KEGIATAN_INTI' => 'Siswa melakukan pengamatan sederhana, mencatat hasil, lalu membandingkan temuan antar kelompok.',
                'KEGIATAN_PENUTUP' => 'Guru menyimpulkan hasil observasi dan menugaskan laporan singkat pengamatan.',
                'LAMPIRAN_MODUL' => 'https://example.com/modul-ajar/pengamatan-ilmiah.pdf',
            ],
            [
                'ID_MODUL_AJAR' => 9104,
                'ID_KKTP' => 9204,
                'KEGIATAN_AWAL' => 'Guru memantik diskusi dengan contoh teks eksposisi dari isu sehari-hari.',
                'KEGIATAN_INTI' => 'Siswa membaca teks, menandai gagasan pokok, lalu memetakan struktur teks secara berkelompok.',
                'KEGIATAN_PENUTUP' => 'Guru memberikan umpan balik hasil analisis dan merangkum poin penting materi.',
                'LAMPIRAN_MODUL' => 'https://example.com/modul-ajar/analisis-teks-eksposisi.pdf',
            ],
            [
                'ID_MODUL_AJAR' => 9105,
                'ID_KKTP' => 9205,
                'KEGIATAN_AWAL' => 'Guru menampilkan studi kasus perilaku di sekolah yang terkait nilai Pancasila.',
                'KEGIATAN_INTI' => 'Siswa mendiskusikan nilai setiap sila, menyusun contoh penerapan, dan presentasi kelompok.',
                'KEGIATAN_PENUTUP' => 'Guru menguatkan karakter yang dipelajari dan memberi tugas jurnal perilaku positif.',
                'LAMPIRAN_MODUL' => 'https://example.com/modul-ajar/pancasila-sekolah.pdf',
            ],
            [
                'ID_MODUL_AJAR' => 9106,
                'ID_KKTP' => 9206,
                'KEGIATAN_AWAL' => 'Guru memperlihatkan contoh masalah logika sederhana yang dekat dengan aktivitas siswa.',
                'KEGIATAN_INTI' => 'Siswa menyusun pseudocode dan flowchart, lalu menguji alur solusi secara berpasangan.',
                'KEGIATAN_PENUTUP' => 'Guru mengevaluasi hasil rancangan logika dan menyampaikan tindak lanjut perbaikan.',
                'LAMPIRAN_MODUL' => 'https://example.com/modul-ajar/pseudocode-flowchart.pdf',
            ],
            [
                'ID_MODUL_AJAR' => 9107,
                'ID_KKTP' => 9207,
                'KEGIATAN_AWAL' => 'Guru memimpin pemanasan dan menjelaskan teknik dasar gerak permainan yang akan dipraktikkan.',
                'KEGIATAN_INTI' => 'Siswa mempraktikkan passing, catching, dan koordinasi gerak melalui drill bertahap.',
                'KEGIATAN_PENUTUP' => 'Pendinginan, refleksi performa gerak, dan evaluasi sikap sportivitas.',
                'LAMPIRAN_MODUL' => 'https://example.com/modul-ajar/gerak-dasar-olahraga.pdf',
            ],
            [
                'ID_MODUL_AJAR' => 9108,
                'ID_KKTP' => 9208,
                'KEGIATAN_AWAL' => 'Guru memperkenalkan contoh karya seni dengan fokus pada warna, garis, dan ritme.',
                'KEGIATAN_INTI' => 'Siswa mengamati karya, mengisi lembar analisis, dan membuat ulasan apresiasi sederhana.',
                'KEGIATAN_PENUTUP' => 'Guru mengulas hasil apresiasi siswa dan menekankan unsur penting dalam karya seni.',
                'LAMPIRAN_MODUL' => 'https://example.com/modul-ajar/apresiasi-seni.pdf',
            ],
            [
                'ID_MODUL_AJAR' => 9109,
                'ID_KKTP' => 9209,
                'KEGIATAN_AWAL' => 'Guru menampilkan garis waktu peristiwa penting menuju proklamasi.',
                'KEGIATAN_INTI' => 'Siswa menyusun timeline, menganalisis sebab akibat, dan mempresentasikan kronologi sejarah.',
                'KEGIATAN_PENUTUP' => 'Guru menegaskan urutan peristiwa dan memberi penguatan nilai nasionalisme.',
                'LAMPIRAN_MODUL' => 'https://example.com/modul-ajar/kronologi-sejarah.pdf',
            ],
            [
                'ID_MODUL_AJAR' => 9110,
                'ID_KKTP' => 9210,
                'KEGIATAN_AWAL' => 'Guru membuka pembelajaran dengan observasi kebutuhan di lingkungan sekolah dan rumah.',
                'KEGIATAN_INTI' => 'Siswa mengidentifikasi peluang usaha, memetakan target pasar, dan menyusun ide bisnis sederhana.',
                'KEGIATAN_PENUTUP' => 'Guru memberi umpan balik atas ide usaha dan menyimpulkan langkah pengembangan berikutnya.',
                'LAMPIRAN_MODUL' => 'https://example.com/modul-ajar/peluang-usaha-sederhana.pdf',
            ],
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ($items as $item) {
            DB::table('modul_ajar')->updateOrInsert(
                ['ID_MODUL_AJAR' => $item['ID_MODUL_AJAR']],
                [
                    'ID_KKTP' => $item['ID_KKTP'],
                    'KEGIATAN_AWAL' => $item['KEGIATAN_AWAL'],
                    'KEGIATAN_INTI' => $item['KEGIATAN_INTI'],
                    'KEGIATAN_PENUTUP' => $item['KEGIATAN_PENUTUP'],
                    'LAMPIRAN_MODUL' => $item['LAMPIRAN_MODUL'],
                ]
            );
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
