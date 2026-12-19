<?php

namespace App\Http\Controllers;

use App\Services\DashboardKepsekService;

class DashboardKepsekController extends Controller
{
    public function index()
    {
        try {
            $service = new DashboardKepsekService();
            $data = $service->getDashboard();
            return response()->json(['status' => 'success', 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}