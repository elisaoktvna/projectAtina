<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'inspektur_admin']);
        Role::create(['name' => 'inspektur_petugas']);
        Role::create(['name' => 'inspektur_approved']);

    }
}
