<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        return view('admin.settings.index');
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'app_description' => 'nullable|string',
            'max_loan_days' => 'required|integer|min:1|max:30',
            'fine_per_day' => 'required|integer|min:0|max:100000',
            'max_books' => 'required|integer|min:1|max:10'
        ]);

        // Update settings
        Setting::set('app_name', $request->app_name, 'text', 'Nama aplikasi');
        Setting::set('app_description', $request->app_description, 'text', 'Deskripsi aplikasi');
        Setting::set('max_loan_days', $request->max_loan_days, 'integer', 'Maksimal hari peminjaman');
        Setting::set('fine_per_day', $request->fine_per_day, 'integer', 'Denda per hari');
        Setting::set('max_books', $request->max_books, 'integer', 'Maksimal buku per siswa');

        // Handle logo upload
        if ($request->hasFile('app_logo')) {
            $request->validate([
                'app_logo' => 'required|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            // Delete old logo if exists
            $oldLogo = Setting::get('app_logo');
            if ($oldLogo && Storage::exists('public/logos/' . $oldLogo)) {
                Storage::delete('public/logos/' . $oldLogo);
            }
            
            // Upload new logo
            $logo = $request->file('app_logo');
            $logoName = time() . '_' . $logo->getClientOriginalName();
            $logo->storeAs('logos', $logoName, 'public');
            Setting::set('app_logo', $logoName, 'image', 'Logo aplikasi');
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
