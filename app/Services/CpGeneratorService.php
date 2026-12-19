<?php

namespace App\Services;

class CpGeneratorService
{
    public function generate(array $data)
    {
        $nilai = $data['nilai'] ?? 0;

        if ($nilai >= 90) {

            $predikat = 'Sangat Baik';

            $templates = [
                'menunjukkan penguasaan materi yang sangat baik',
                'mampu memahami materi dengan sangat baik',
                'aktif dan unggul dalam pembelajaran',
            ];
        }
        elseif ($nilai >= 75) {

            $predikat = 'Baik';

            $templates = [
                'menunjukkan pemahaman yang baik',
                'cukup aktif dalam pembelajaran',
                'mampu memahami materi dengan baik',
            ];
        }
        else {

            $predikat = 'Cukup';

            $templates = [
                'masih perlu meningkatkan pemahaman materi',
                'perlu meningkatkan konsistensi belajar',
                'masih memerlukan pendampingan belajar',
            ];
        }

        /**
         * Pilih kalimat random
         */
        $mainSentence =
            $templates[array_rand($templates)];

        /**
         * Analisis kehadiran
         */
        $attendanceSentence = '';

        if (($data['alpha'] ?? 0) >= 5) {

            $attendanceSentence =
                ' Kehadiran siswa perlu menjadi perhatian.';
        }

        /**
         * Generate final description
         */
        $description =
            'Siswa ' .
            $mainSentence .
            ' pada mata pelajaran ' .
            $data['mapel'] .
            '.' .
            $attendanceSentence;

        return [
            'predikat' => $predikat,
            'deskripsi' => $description,
        ];
    }
}