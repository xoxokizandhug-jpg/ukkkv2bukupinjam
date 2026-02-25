<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserLog;
use App\Models\ActivityLog;

class LogController extends Controller
{
    /**
     * Menampilkan log aktivitas user (admin dan member)
     * Fungsi: Menampilkan riwayat aktivitas semua user
     * Route: GET /admin/logs/user
     * View: admin.logs.user-logs
     */
    public function userLogs()
    {
        // Ambil semua log user dengan relasi user
        // Urutkan dari yang terbaru
        // Pagination 50 data per halaman
        $userLogs = UserLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('admin.logs.user-logs', compact('userLogs'));
    }

    /**
     * Menampilkan log aktivitas sistem
     * Fungsi: Menampilkan riwayat aktivitas sistem (CRUD, security, transaction)
     * Route: GET /admin/logs/activity
     * View: admin.logs.activity-logs
     */
    public function activityLogs()
    {
        // Ambil semua log aktivitas dengan relasi performedBy dan target
        // Urutkan dari yang terbaru
        // Pagination 50 data per halaman
        $activityLogs = ActivityLog::with(['performedBy', 'target'])
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('admin.logs.activity-logs', compact('activityLogs'));
    }

    /**
     * Pencarian log user berdasarkan filter
     * Fungsi: Filter log user berdasarkan kriteria
     * Parameter: user_type, action, date_from, date_to
     * Method: GET /admin/logs/user/search
     */
    public function searchUserLogs(Request $request)
    {
        // Query dasar untuk log user
        $query = UserLog::with('user');

        // Filter berdasarkan tipe user (admin/member)
        if ($request->filled('user_type')) {
            $query->where('user_type', $request->user_type);
        }

        // Filter berdasarkan aksi (login, logout, borrow, return, dll)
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

        return view('admin.logs.user-logs', compact('userLogs'));
    }

    /**
     * Pencarian log aktivitas sistem berdasarkan filter
     * Fungsi: Filter log sistem berdasarkan kriteria
     * Parameter: log_type, module, activity, date_from, date_to
     * Method: GET /admin/logs/activity/search
     */
    public function searchActivityLogs(Request $request)
    {
        // Query dasar untuk log aktivitas
        $query = ActivityLog::with(['performedBy', 'target']);

        // Filter berdasarkan tipe log (system, security, transaction, user_management)
        if ($request->filled('log_type')) {
            $query->where('log_type', $request->log_type);
        }

        // Filter berdasarkan module (books, members, transactions, settings)
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        // Filter berdasarkan aktivitas
        if ($request->filled('activity')) {
            $query->where('activity', 'like', '%' . $request->activity . '%');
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
        $activityLogs = $query->orderBy('created_at', 'desc')->paginate(50);

        return view('admin.logs.activity-logs', compact('activityLogs'));
    }

    /**
     * Preview log aktivitas untuk JavaScript auto-filter
     * Fungsi: Return JSON data untuk preview
     * Parameter: log_type, module, activity, date_from, date_to
     * Method: GET /admin/logs/activity/preview
     */
    public function previewActivityLogs(Request $request)
    {
        $query = ActivityLog::with(['performedBy', 'target']);

        // Filter berdasarkan tipe log
        if ($request->filled('log_type')) {
            $query->where('log_type', $request->log_type);
        }

        // Filter berdasarkan module
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        // Filter berdasarkan aktivitas
        if ($request->filled('activity')) {
            $query->where('activity', 'like', '%' . $request->activity . '%');
        }

        // Filter berdasarkan tanggal mulai
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Filter berdasarkan tanggal akhir
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->orderBy('created_at', 'desc')->limit(50)->get();

        $data = $logs->map(function($log) {
            return [
                'created_at' => $log->created_at->format('d M Y H:i'),
                'log_type' => ucfirst($log->log_type),
                'log_type_color' => $log->log_type == 'system' ? 'secondary' : 
                                 ($log->log_type == 'security' ? 'danger' : 
                                 ($log->log_type == 'transaction' ? 'info' : 'primary')),
                'activity' => $log->activity,
                'description' => $log->description ?? '-',
                'module' => $log->module ?? '-',
                'performed_by' => $log->performedBy ? $log->performedBy->nama_lengkap : 'System',
                'performed_by_type' => $log->performed_by_type ?? 'System',
                'target' => $log->target ? $log->target->nama_lengkap : '-',
                'target_type' => $log->target_type ?? '-'
            ];
        });

        return response()->json($data);
    }
}
