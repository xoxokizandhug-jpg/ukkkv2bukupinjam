<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::guard('member')->user();
        return view('member.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::guard('member')->user();
        
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas' => 'required|string|max:50',
            'jurusan' => 'nullable|string|max:100',
            'no_telepon' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255|unique:members,email,' . $user->id,
            'alamat' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->except(['password', 'photo']);
        
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($user->photo && Storage::exists('public/photos/' . $user->photo)) {
                Storage::delete('public/photos/' . $user->photo);
            }
            
            // Upload new photo
            $photo = $request->file('photo');
            $photoName = time() . '_' . $photo->getClientOriginalName();
            $photo->storeAs('photos', $photoName, 'public');
            $data['photo'] = $photoName;
        }

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return redirect()->route('member.profile.edit')
            ->with('success', 'Profile berhasil diperbarui!');
    }
}
