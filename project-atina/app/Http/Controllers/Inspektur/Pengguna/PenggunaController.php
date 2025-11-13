<?php

namespace App\Http\Controllers\Inspektur\Pengguna;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PenggunaController extends Controller
{
    /**
     * Menampilkan daftar semua pengguna.
     */
    public function index()
    {
        $users = User::with('role')->latest()->paginate(10);
        return view('inspektur.setting.pengguna.index', compact('users'));
    }

    /**
     * Menampilkan form untuk membuat pengguna baru. (CREATE form)
     */
    public function create()
    {
        $roles = Role::all();
        return view('inspektur.setting.pengguna.create', compact('roles'));
    }

    /**
     * Menyimpan pengguna baru ke database. (CREATE logic)
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users',
            'email' => 'required|string|email|max:255|unique:users', // <-- DITAMBAHKAN
            'id_role' => 'required|exists:roles,id',
            'jabatan' => 'nullable|string|max:100', // <-- DITAMBAHKAN
            'password' => 'required|string|min:8|confirmed',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);

        if ($request->hasFile('profile_picture')) {
            $validatedData['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        User::create($validatedData);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit pengguna. (UPDATE form)
     */
    public function edit(User $pengguna) // Route-Model Binding
    {
        $roles = Role::all();
        return view('inspektur.setting.pengguna.edit', compact('pengguna', 'roles'));
    }

    /**
     * Mengupdate data pengguna di database. (UPDATE logic)
     */
    public function update(Request $request, User $pengguna)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:50', Rule::unique('users')->ignore($pengguna->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($pengguna->id)], // <-- DITAMBAHKAN
            'id_role' => 'required|exists:roles,id',
            'jabatan' => 'nullable|string|max:100', // <-- DITAMBAHKAN
            'password' => 'nullable|string|min:8|confirmed',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Logika update password (jika diisi)
        if (!empty($validatedData['password'])) {
            $validatedData['password'] = Hash::make($validatedData['password']);
        } else {
            unset($validatedData['password']); // Hapus password dari array jika kosong
        }

        // PERBAIKAN: Logika update gambar profil
        if ($request->hasFile('profile_picture')) {
            // 1. Hapus gambar lama jika ada
            if ($pengguna->profile_picture) {
                Storage::disk('public')->delete($pengguna->profile_picture);
            }
            // 2. Simpan gambar baru
            $validatedData['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        $pengguna->update($validatedData);

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna dari database. (DELETE)
     */
    public function destroy(User $pengguna)
    {
        // PERBAIKAN: Hapus file profile picture dari storage sebelum hapus user
        if ($pengguna->profile_picture) {
            Storage::disk('public')->delete($pengguna->profile_picture);
        }

        $pengguna->delete();
        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
