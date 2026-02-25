<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserLog;
use Illuminate\Support\Facades\Auth;

class LogController extends Controller
{
    /**
     * Menampilkan log aktivitas pribadi member
     * Fungsi: Menampilkan riwayat aktivitas user yang sedang login
     * Filter: Hanya menampilkan log user yang sedang login
     * Route: GET /member/logs
     * View: member.logs.index
     */
    public function index()
    {
        // Ambil ID member yang sedang login
        $memberId = Auth::guard('member')->id();
        
        // Ambil log hanya untuk member yang sedang login
        // Urutkan dari yang terbaru
        // Pagination 50 data per halaman
        $userLogs = UserLog::where('user_type', 'member')
            ->where('user_id', $memberId)
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('member.logs.index', compact('userLogs'));
    }

    /**
     * Pencarian log aktivitas pribadi member
     * Fungsi: Filter log pribadi berdasarkan kriteria
     * Parameter: action, date_from, date_to
     * Method: GET /member/logs/search
     */
    public function search(Request $request)
    {
        // Ambil ID member yang sedang login
        $memberId = Auth::guard('member')->id();
        
        // Query dasar untuk log user member yang sedang login
        $query = UserLog::where('user_type', 'member')
            ->where('user_id', $memberId);

        // Filter berdasarkan aksi (login, logout, borrow, return)
        if ($request->filled('action')) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }

        // Filter berdasarkan tanggal mulai
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Filter berdasarkan tanggal akhir
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Eksekusi query dengan pagination
        $userLogs = $query->orderBy('created_at', 'desc')->paginate(50);

        return view('member.logs.index', compact('userLogs'));
    }
}
