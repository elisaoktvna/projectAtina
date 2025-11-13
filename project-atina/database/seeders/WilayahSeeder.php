<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class WilayahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::unprepared(File::get(database_path('sql/regencies.sql')));
        $this->command->info('Tabel kabupaten berhasil di-seed.');

        DB::unprepared(File::get(database_path('sql/subdistricts.sql')));
        $this->command->info('Tabel kecamatan berhasil di-seed.');

        DB::unprepared(File::get(database_path('sql/villages.sql')));
        $this->command->info('Tabel desa berhasil di-seed.');
    }
}
