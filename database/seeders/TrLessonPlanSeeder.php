<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrLessonPlanSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['id_lesson_plan' => 8101, 'id_atp' => 7101, 'kode_mapel' => 'MAT001', 'id_kelas' => 101, 'materi' => 'Operasi aljabar dasar dan penyederhanaan bentuk', 'status' => 'Draft'],
            ['id_lesson_plan' => 8102, 'id_atp' => 7102, 'kode_mapel' => 'BIG001', 'id_kelas' => 102, 'materi' => 'Greeting, introduction, dan self introduction', 'status' => 'Draft'],
            ['id_lesson_plan' => 8103, 'id_atp' => 7103, 'kode_mapel' => 'MP003', 'id_kelas' => 103, 'materi' => 'Langkah pengamatan dan pencatatan hasil eksperimen', 'status' => 'Diajukan'],
            ['id_lesson_plan' => 8104, 'id_atp' => 7104, 'kode_mapel' => 'MP004', 'id_kelas' => 104, 'materi' => 'Menemukan gagasan pokok pada teks eksposisi', 'status' => 'Draft'],
            ['id_lesson_plan' => 8105, 'id_atp' => 7105, 'kode_mapel' => 'MP005', 'id_kelas' => 105, 'materi' => 'Penerapan nilai sila Pancasila di sekolah', 'status' => 'Disetujui'],
            ['id_lesson_plan' => 8106, 'id_atp' => 7106, 'kode_mapel' => 'MP006', 'id_kelas' => 106, 'materi' => 'Pseudocode dan flowchart dasar', 'status' => 'Draft'],
            ['id_lesson_plan' => 8107, 'id_atp' => 7107, 'kode_mapel' => 'MP007', 'id_kelas' => 107, 'materi' => 'Gerak dasar passing dan catching', 'status' => 'Diajukan'],
            ['id_lesson_plan' => 8108, 'id_atp' => 7108, 'kode_mapel' => 'MP008', 'id_kelas' => 108, 'materi' => 'Mengenal unsur warna, garis, dan ritme', 'status' => 'Draft'],
            ['id_lesson_plan' => 8109, 'id_atp' => 7109, 'kode_mapel' => 'MP009', 'id_kelas' => 109, 'materi' => 'Kronologi menuju proklamasi kemerdekaan', 'status' => 'Disetujui'],
            ['id_lesson_plan' => 8110, 'id_atp' => 7110, 'kode_mapel' => 'MP010', 'id_kelas' => 110, 'materi' => 'Identifikasi peluang usaha sederhana', 'status' => 'Draft'],
        ];

        foreach ($items as $index => $item) {
            $startDate = now()->startOfWeek()->addWeeks($index)->setTime(7, 0, 0);
            $endDate = (clone $startDate)->addDays(4)->setTime(9, 0, 0);

            DB::table('tr_lesson_plan')->updateOrInsert(
                ['ID_LESSON_PLAN' => $item['id_lesson_plan']],
                [
                    'ID_ATP' => $item['id_atp'],
                    'KODE_MAPEL' => $item['kode_mapel'],
                    'ID_KELAS' => $item['id_kelas'],
                    'TGL_MULAI_LESSON_PLAN' => $startDate->format('Y-m-d H:i:s'),
                    'TGL_SELESAI_LESSON_PLAN' => $endDate->format('Y-m-d H:i:s'),
                    'MATERI_PELAJARAN' => $item['materi'],
                    'STATUS_LESSON_PLAN' => $item['status'],
                    'NIP_VALIDATOR_LESSON_PLAN' => in_array($item['status'], ['Diajukan', 'Disetujui'], true) ? 'GRU001' : null,
                ]
            );
        }
    }
}
