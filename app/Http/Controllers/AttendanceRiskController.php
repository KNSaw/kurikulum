<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AttendanceRiskService;

class AttendanceRiskController extends Controller
{
    protected $service;

    public function __construct(AttendanceRiskService $service)
    {
        $this->service = $service;
    }


    public function index(Request $request)
    {
        $students = $this->service->getStudentAttendanceStats([
            'id_kelas' => $request->id_kelas,
            'kode_ta' => $request->kode_ta,
            'search' => $request->search,
        ]);

        $highRisk = collect($students)
            ->where('risk', 'TINGGI')
            ->values();

        return response()->json([
            'message' => 'Data attendance risk berhasil diambil',
            'data' => [
                'all_students' => $students,
                'high_risk_students' => $highRisk,
            ]
        ]);
    }


    public function rekapKelas(Request $request)
    {
        $data = $this->service->getClassAttendanceRecap([
            'id_kelas' => $request->id_kelas,
            'kode_ta' => $request->kode_ta,
            'search' => $request->search,
        ]);

        return response()->json([
            'message' => 'Rekap absensi kelas berhasil diambil',
            'data' => $data,
        ]);
    }
}