<?php

namespace App\Observers;

use App\Models\TrLessonPlan;
use App\Models\TrNotifikasi;
use Carbon\Carbon;

class LessonPlanObserver
{
    /**
     * Handle the TrLessonPlan "created" event.
     */
    public function created(TrLessonPlan $trLessonPlan): void
    {
        //
    }

    /**
     * Handle the TrLessonPlan "updated" event.
     */
    public function updated(TrLessonPlan $trLessonPlan): void
    {
        if ($trLessonPlan->isDirty('STATUS_LESSON_PLAN') && $trLessonPlan->STATUS_LESSON_PLAN === 'Disetujui') {
            
            $nipGuru = optional(optional($trLessonPlan->atp)->guruMapel)->NIP_KARYAWAN;

            if ($nipGuru) {
                TrNotifikasi::create([
                    'NIP_PENERIMA' => $nipGuru,
                    'JUDUL_NOTIF'  => 'Lesson Plan Disetujui',
                    'PESAN_NOTIF'  => "Lesson Plan materi '{$trLessonPlan->MATERI_PELAJARAN}' sudah divalidasi.",
                    'IS_READ'      => false,
                    'TGL_NOTIF'    => now(),
                ]);
            }
        }
    }

    /**
     * Handle the TrLessonPlan "deleted" event.
     */
    public function deleted(TrLessonPlan $trLessonPlan): void
    {
        //
    }

    /**
     * Handle the TrLessonPlan "restored" event.
     */
    public function restored(TrLessonPlan $trLessonPlan): void
    {
        //
    }

    /**
     * Handle the TrLessonPlan "force deleted" event.
     */
    public function forceDeleted(TrLessonPlan $trLessonPlan): void
    {
        //
    }
}
