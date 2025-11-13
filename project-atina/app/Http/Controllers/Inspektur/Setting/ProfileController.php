<?php

namespace App\Http\Controllers\Inspektur\Setting;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('inspektur.setting.profile.show', compact('user'));
    }

    /**
     * Memproses update profil (nama, username, email, foto).
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi Input
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            // Validasi username: harus unik, TAPI abaikan jika itu username dia sendiri
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            // PERBAIKAN: Menambahkan validasi Email
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            // Validasi foto: opsional, harus gambar, maks 2MB
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $dataToUpdate = [
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email, // <-- PERBAIKAN: Menambahkan email ke data update
        ];

        // 2. Cek jika ada file foto baru di-upload
        if ($request->hasFile('profile_picture')) {

            // 3. Hapus foto lama jika ada
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            // 4. Simpan foto baru dan dapatkan path-nya
            $path = $request->file('profile_picture')->store('profile-pictures', 'public');
            $dataToUpdate['profile_picture'] = $path;
        }

        // 5. Update data user ke database
        $user->update($dataToUpdate);

        // 6. Kembalikan dengan pesan sukses
        return back()->with('status', 'Profil berhasil diperbarui!');
    }

    /**
     * Memproses update password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ]);

        $user = Auth::user();

        // Cek apakah password lama cocok
        if (!Hash::check($request->current_password, $user->password)) {
            // Jika tidak cocok, kembalikan dengan error pada field 'current_password'
            return back()->withErrors(['current_password' => 'Password lama Anda tidak sesuai.']);
        }

        // 1. Update password di database
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // 2. Logout dari perangkat lain
        Auth::logoutOtherDevices($request->password);

        // 3. Kembalikan ke halaman profil dengan pesan sukses
        return back()->with('status', 'Password berhasil diperbarui (dan sesi di perangkat lain telah di-logout)!');
    }
}
