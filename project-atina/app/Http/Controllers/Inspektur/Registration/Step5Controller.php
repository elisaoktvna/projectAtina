<?php

namespace App\Http\Controllers\Inspektur\Registration;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan kamu sudah install barryvdh/laravel-dompdf


class Step5Controller extends Controller
{
    public function create()
    {
        return view('inspektur.registration.steps.step5');
    }

    public function store(Request $request)
    {
        // Aturan validasi untuk semua field dari Step 6
        $rules = [
            // =======================================================
            // BAGIAN 1: DATA BUDIDAYA (FORM BIASA)
            // =======================================================
            'air_tanah'         => ['nullable', 'string', Rule::in(['air_sumur', 'air_sungai'])],
            'pompa'             => ['nullable', 'string', Rule::in(['tidak', 'pakai'])],
            'catatan_pompa'     => 'nullable|string|max:255',
            'kincir'            => ['nullable', 'string', Rule::in(['tidak', 'pakai'])],
            'catatan_kincir'    => 'nullable|string|max:255',
            'pengaman'          => ['nullable', 'string', Rule::in(['tidak', 'pakai'])],
            'catatan_pengaman'  => 'nullable|string|max:255',
            'kondisi_pengaman'  => ['nullable', 'string', Rule::in(['baik', 'rusak'])],
            'pakan'             => ['nullable', 'string', Rule::in(['tidak', 'pakai'])],
            'catatan_pakan'     => 'nullable|string|max:255',
            'penyakit'          => ['nullable', 'string', Rule::in(['tidak', 'ada'])],
            'catatan_penyakit'   => 'nullable|string|max:255',
            'kematian'          => ['nullable', 'string', Rule::in(['tidak', 'ada'])],
            'catatan_kematian'  => 'nullable|string|max:255',
            'lumpur'            => ['nullable', 'string', Rule::in(['tidak', 'ada'])],
            'catatan_lumpur'    => 'nullable|string|max:255',

            // =======================================================
            // BAGIAN 2: DATA PANEN (TABEL DINAMIS)
            // =======================================================

            // --- Tabel Panen Windu ---
            'panen_windu'                   => 'nullable|array', // Pastikan panen_windu adalah array
            'panen_windu.*.tanggal'         => 'nullable|string|max:100', // '*' berarti validasi ini berlaku untuk semua item dalam array
            'panen_windu.*.umur'            => 'nullable|numeric',
            'panen_windu.*.total_panen'     => 'nullable|numeric',
            'panen_windu.*.kedokan'         => 'nullable|string|max:100',
            'panen_windu.*.pembeli'         => 'nullable|string|max:150',
            'panen_windu.*.keterangan'      => 'nullable|array', // Ini adalah grup checkbox, jadi harus array

            // --- Tabel Panen Bandeng ---
            'panen_bandeng'                 => 'nullable|array',
            'panen_bandeng.*.tanggal'       => 'nullable|date',
            'panen_bandeng.*.umur'          => 'nullable|string|max:50',
            'panen_bandeng.*.total_panen'   => 'nullable|numeric',
            'panen_bandeng.*.kedokan'       => 'nullable|string|max:100',
            'panen_bandeng.*.pembeli'       => 'nullable|string|max:150',
            'panen_bandeng.*.keterangan'    => 'nullable|array',

            // --- Tabel Panen Lain-lain ---
            'panen_lain'                    => 'nullable|array',
            'panen_lain.*.tanggal'          => 'nullable|date',
            'panen_lain.*.jenis'            => 'nullable|string|max:100',
            'panen_lain.*.total_panen'      => 'nullable|numeric',
            'panen_lain.*.pembeli'          => 'nullable|string|max:150',
            'panen_lain.*.keterangan'       => ['nullable', 'string', Rule::in(['baik', 'cukup', 'kurang'])], // Ini grup radio button
        ];

        // Lakukan validasi data
        $validatedData = $request->validate($rules);

        // --- PROSES PENYIMPANAN DATA DI SINI (JIKA DIPERLUKAN) ---
        // Jika Anda hanya menyimpan ke IDB, bagian ini bisa dikosongkan.
        // Jika ingin menyimpan ke database server, logikanya ada di sini.

        // Untuk melihat data yang berhasil tervalidasi saat development
        // dd($validatedData);

        // Jika validasi berhasil, arahkan ke Step 7
        return redirect()->route('registration.step7.create')->with('success', 'Data Step 6 berhasil divalidasi!');
    }

    public function preview(Request $request)
    {
        $draftData = $request->all();

        $pdf = PDF::loadView('inspektur.registration.pdf.step5-pdf', compact('draftData'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream('preview-step5.pdf');
    }

}
