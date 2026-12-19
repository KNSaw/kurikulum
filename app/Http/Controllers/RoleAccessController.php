<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RoleAccessController extends Controller
{
    public function waka(Request $request)
    {
        return response()->json([
            'message' => 'Halo Waka, kamu berhasil masuk route khusus waka.'
        ]);
    }

    public function guru(Request $request)
    {
        return response()->json([
            'message' => 'Halo Guru, kamu berhasil masuk route khusus guru.'
        ]);
    }

    public function waliKelas(Request $request)
    {
        return response()->json([
            'message' => 'Halo Wali Kelas, kamu berhasil masuk route khusus wali kelas.'
        ]);
    }

    public function kepsek(Request $request)
    {
        return response()->json([
            'message' => 'Halo Kepsek, kamu berhasil masuk route khusus kepsek.'
        ]);
    }

    public function koordinatorPkl(Request $request)
    {
        return response()->json([
            'message' => 'Halo Koordinator PKL, kamu berhasil masuk route khusus koordinator PKL.'
        ]);
    }

    public function siswa(Request $request)
    {
        return response()->json([
            'message' => 'Halo Siswa, kamu berhasil masuk route khusus siswa.'
        ]);
    }

    public function ortu(Request $request)
    {
        return response()->json([
            'message' => 'Halo Ortu, kamu berhasil masuk route khusus ortu.'
        ]);
    }

}
