<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrNotifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $userNip = Auth::user()->NIP; 

        $notifications = TrNotifikasi::where('NIP_PENERIMA', $userNip)
            ->orderBy('TGL_NOTIF', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $notifications
        ]);
    }

    public function markAsRead($id)
    {
        $notification = TrNotifikasi::find($id);

        if ($notification) {
            $notification->update(['IS_READ' => 1]);
            return response()->json(['success' => true, 'message' => 'Notifikasi dibaca']);
        }

        return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
    }
}