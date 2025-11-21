<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'inspektur_admin')->first();

        // 2. Buat User Admin jika belum ada
        User::firstOrCreate(
            ['username' => 'admin'], // Cari berdasarkan username 'admin'
            [
                'id_role' => $adminRole->id, // Ambil id dari role di atas
                'nama' => 'Elisa',
                'email' => 'admin@gmail.com',
                'jabatan' => 'Admin',
                'password' => Hash::make('admin_atina'), // GANTI INI
                // 'profile_picture' => null, // Biarkan default jika boleh null
            ]
        );
    }
}
