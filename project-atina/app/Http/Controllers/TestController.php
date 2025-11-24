<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function showDraftData($id)
    {
        // 1. Ambil data registrasi berdasarkan ID
        $registration = Registration::find($id);

        // Cek apakah data ditemukan
        if (!$registration) {
            dd('Error: Registrasi dengan ID ' . $id . ' tidak ditemukan.');
        }

        // 2. Tampilkan isi kolom 'draft_data' menggunakan dd()
        // Karena kolomnya bertipe JSON, Laravel akan otomatis mengonversinya menjadi array/object PHP
        dd($registration->draft_data);

        // Jika Anda hanya ingin melihat nilainya sebagai string JSON murni:
        // dd($registration->getRawOriginal('draft_data'));
    }
}
