<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Services\LogService;

class AuthController extends Controller
{
    /**
     * Menampilkan form login
     * Fungsi: Menampilkan halaman login
     * Route: GET /login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Proses login
     * Fungsi: Autentikasi user dan redirect ke dashboard
     * Validasi: Username, password, dan user_type wajib diisi
     * Logging: Mencatat aktivitas login ke user_logs
     * Route: POST /login
     */
    public function login(Request $request)
    {
        // Validasi input login
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'user_type' => 'required|in:admin,member'
        ]);

        $credentials = $request->only('username', 'password');
        
        // Tentukan guard berdasarkan user_type
        if ($request->user_type === 'admin') {
            $guard = 'admin';
        } else {
            $guard = 'member';
        }

        // Coba autentikasi
        if (Auth::guard($guard)->attempt($credentials)) {
            $request->session()->regenerate();
            
            // Ambil user yang login untuk logging
            $user = Auth::guard($guard)->user();
            
            // Log aktivitas login
            LogService::logLogin($request->user_type, $user->id, $user->username ?? $user->nama_lengkap);
            
            // Redirect ke dashboard yang sesuai
            if ($guard === 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            } else {
                return redirect()->intended(route('member.dashboard'));
            }
        }

        // Jika login gagal
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->withInput($request->except('password'));
    }

    /**
     * Proses logout
     * Fungsi: Logout user dan redirect ke halaman login
     * Logging: Mencatat aktivitas logout ke user_logs
     * Route: POST /logout
     */
    public function logout(Request $request)
    {
        // Ambil user info sebelum logout untuk logging
        $userType = null;
        $userId = null;
        $userName = null;
        
        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
            $userType = 'admin';
            $userId = $user->id;
            $userName = $user->username;
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('member')->check()) {
            $user = Auth::guard('member')->user();
            $userType = 'member';
            $userId = $user->id;
            $userName = $user->username ?? $user->nama_lengkap;
            Auth::guard('member')->logout();
        }

        // Log aktivitas logout jika ada user yang login
        if ($userType && $userId && $userName) {
            LogService::logLogout($userType, $userId, $userName);
        }

        // Invalidate session dan regenerate token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Menampilkan form register
     * Fungsi: Menampilkan halaman register member
     * Route: GET /register
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Proses register member
     * Fungsi: Membuat akun member baru
     * Validasi: Semua field member wajib diisi sesuai aturan
     * Logging: Mencatat aktivitas create member
     * Route: POST /register
     */
    public function register(Request $request)
    {
        // Validasi data registrasi member
        $request->validate([
            'nisn' => 'required|string|unique:members',
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|unique:members|max:255',
            'password' => 'required|string|min:6|confirmed',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas' => 'required|string|max:50',
            'jurusan' => 'nullable|string|max:100',
            'no_telepon' => 'nullable|string|max:15',
            'email' => 'nullable|email|unique:members|max:255',
            'alamat' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date'
        ]);

        // Buat member baru
        $member = Member::create([
            'nisn' => $request->nisn,
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'jenis_kelamin' => $request->jenis_kelamin,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'no_telepon' => $request->no_telepon,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        // Log aktivitas create member (jika ada admin yang login)
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();
            LogService::logAdminActivity('create_member', 'Mendaftarkan member baru: ' . $member->nama_lengkap, 'members', [
                'member_id' => $member->id,
                'nisn' => $member->nisn,
                'username' => $member->username,
                'nama_lengkap' => $member->nama_lengkap
            ]);
        }

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}
