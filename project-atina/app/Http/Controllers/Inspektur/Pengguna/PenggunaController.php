<?php

namespace App\Http\Controllers\Inspektur\Pengguna;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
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
            'id_role' => 'required|exists:roles,id',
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
            'id_role' => 'required|exists:roles,id',
            'password' => 'nullable|string|min:8|confirmed',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if (!empty($validatedData['password'])) {
            $validatedData['password'] = Hash::make($validatedData['password']);
        } else {
            unset($validatedData['password']); // Hapus password dari array jika kosong
        }

        // Handle file upload
        // (Tambahkan logika untuk hapus gambar lama jika ada)

        $pengguna->update($validatedData);

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna dari database. (DELETE)
     */
    public function destroy(User $pengguna)
    {
        // (Tambahkan logika untuk hapus file profile picture dari storage)
        $pengguna->delete();
        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
