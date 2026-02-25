<?php

namespace App\Services;

use App\Models\UserLog;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Auth;

class LogService
{
    /**
     * Log user activity (untuk admin dan member)
     * Fungsi: Mencatat aktivitas user ke user_logs table
     * Parameter: userType (admin/member), userId, action, description
     */
    public static function logUserActivity($userType, $userId, $action, $description = null, $oldValues = null, $newValues = null)
    {
        UserLog::create([
            'user_type' => $userType,
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'old_values' => $oldValues,
            'new_values' => $newValues
        ]);
    }

    /**
     * Log admin activity (khusus untuk admin)
     * Fungsi: Mencatat aktivitas admin ke user_logs dan activity_logs
     * Parameter: action, description, module, metadata
     */
    public static function logAdminActivity($action, $description = null, $module = null, $metadata = null)
    {
        // Ambil data admin yang sedang login
        $admin = Auth::guard('admin')->user();
        
        if (!$admin) {
            return; // Jika tidak ada admin yang login, tidak log
        }

        // Log ke user_logs table
        self::logUserActivity('admin', $admin->id, $action, $description, null, $metadata);
        
        // Log ke activity_logs table
        self::logActivity(
            'user_management',
            $action,
            $description,
            $module,
            $admin->id,
            'admin',
            null,
            null,
            $metadata
        );
    }

    /**
     * Log activity ke activity_logs table
     * Fungsi: Mencatat aktivitas sistem ke activity_logs table
     */
    public static function logActivity($logType, $activity, $description = null, $module = null, $performedBy = null, $performedByType = 'admin', $targetId = null, $targetType = null, $metadata = null)
    {
        ActivityLog::create([
            'log_type' => $logType,
            'activity' => $activity,
            'description' => $description,
            'module' => $module,
            'performed_by' => $performedBy,
            'performed_by_type' => $performedByType,
            'target_id' => $targetId,
            'target_type' => $targetType,
            'metadata' => $metadata,
            'ip_address' => Request::ip()
        ]);
    }

    /**
     * Log login activity (admin dan member)
     * Fungsi: Mencatat aktivitas login
     */
    public static function logLogin($userType, $userId, $userName)
    {
        // Log ke user_logs
        self::logUserActivity($userType, $userId, 'login', "User {$userName} logged in");
        
        // Log ke activity_logs
        self::logActivity(
            'security',
            'user_login',
            "User {$userName} logged in successfully",
            'authentication',
            $userId,
            $userType
        );
    }

    /**
     * Log logout activity (admin dan member)
     * Fungsi: Mencatat aktivitas logout
     */
    public static function logLogout($userType, $userId, $userName)
    {
        // Log ke user_logs
        self::logUserActivity($userType, $userId, 'logout', "User {$userName} logged out");
        
        // Log ke activity_logs
        self::logActivity(
            'security',
            'user_logout',
            "User {$userName} logged out",
            'authentication',
            $userId,
            $userType
        );
    }

    /**
     * Log create activity (admin)
     * Fungsi: Mencatat aktivitas create oleh admin
     */
    public static function logCreate($module, $itemName, $performedBy = null, $performedByType = 'admin', $metadata = null)
    {
        // Jika performedBy tidak diisi, gunakan admin yang sedang login
        if (!$performedBy && $performedByType === 'admin') {
            $admin = Auth::guard('admin')->user();
            if ($admin) {
                $performedBy = $admin->id;
            }
        }

        self::logActivity(
            'user_management',
            'create_' . $module,
            "Created new {$module}: {$itemName}",
            $module,
            $performedBy,
            $performedByType,
            null,
            null,
            $metadata
        );
    }

    /**
     * Log update activity (admin)
     * Fungsi: Mencatat aktivitas update oleh admin
     */
    public static function logUpdate($module, $itemName, $oldValues, $newValues, $performedBy = null, $performedByType = 'admin')
    {
        // Jika performedBy tidak diisi, gunakan admin yang sedang login
        if (!$performedBy && $performedByType === 'admin') {
            $admin = Auth::guard('admin')->user();
            if ($admin) {
                $performedBy = $admin->id;
            }
        }

        self::logActivity(
            'user_management',
            'update_' . $module,
            "Updated {$module}: {$itemName}",
            $module,
            $performedBy,
            $performedByType,
            null,
            null,
            [
                'old_values' => $oldValues,
                'new_values' => $newValues
            ]
        );
    }

    /**
     * Log delete activity (admin)
     * Fungsi: Mencatat aktivitas delete oleh admin
     */
    public static function logDelete($module, $itemName, $deletedData, $performedBy = null, $performedByType = 'admin')
    {
        // Jika performedBy tidak diisi, gunakan admin yang sedang login
        if (!$performedBy && $performedByType === 'admin') {
            $admin = Auth::guard('admin')->user();
            if ($admin) {
                $performedBy = $admin->id;
            }
        }

        self::logActivity(
            'user_management',
            'delete_' . $module,
            "Deleted {$module}: {$itemName}",
            $module,
            $performedBy,
            $performedByType,
            null,
            null,
            [
                'deleted_data' => $deletedData
            ]
        );
    }

    /**
     * Log transaction activity (admin dan member)
     * Fungsi: Mencatat aktivitas transaksi
     */
    public static function logTransaction($activity, $description, $memberId = null, $metadata = null)
    {
        // Jika admin yang melakukan transaksi, log sebagai admin
        $admin = Auth::guard('admin')->user();
        if ($admin) {
            self::logActivity(
                'transaction',
                $activity,
                $description,
                'transactions',
                $admin->id,
                'admin',
                $memberId,
                'member',
                $metadata
            );
        } else {
            // Jika member yang melakukan transaksi
            self::logActivity(
                'transaction',
                $activity,
                $description,
                'transactions',
                null,
                null,
                $memberId,
                'member',
                $metadata
            );
        }
    }

    /**
     * Log system activity
     * Fungsi: Mencatat aktivitas sistem
     */
    public static function logSystem($activity, $description, $metadata = null)
    {
        self::logActivity(
            'system',
            $activity,
            $description,
            null,
            null,
            null,
            null,
            null,
            $metadata
        );
    }

    /**
     * Log security activity
     * Fungsi: Mencatat aktivitas keamanan
     */
    public static function logSecurity($activity, $description, $metadata = null)
    {
        // Ambil user yang sedang login (admin atau member)
        $admin = Auth::guard('admin')->user();
        $member = Auth::guard('member')->user();
        
        $performedBy = null;
        $performedByType = null;
        
        if ($admin) {
            $performedBy = $admin->id;
            $performedByType = 'admin';
        } elseif ($member) {
            $performedBy = $member->id;
            $performedByType = 'member';
        }
        
        self::logActivity(
            'security',
            $activity,
            $description,
            'security',
            $performedBy,
            $performedByType,
            null,
            null,
            $metadata
        );
    }
}
