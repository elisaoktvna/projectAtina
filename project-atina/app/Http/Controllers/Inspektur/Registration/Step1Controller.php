<?php

namespace App\Http\Controllers\Inspektur\Registration;

use Carbon\Carbon;
use App\Models\Pond;
use App\Models\Farmer;
use App\Models\Regency;
use App\Models\Village;
use App\Models\PondStatus;
use App\Models\Subdistrict;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class Step1Controller extends Controller
{

    public function create()
    {
        // $subdistricts = Subdistrict::all();

        // Ambil reg & code terakhir

        $lastPond = Pond::latest()->first();
        $lastReg  = $lastPond ? $lastPond->reg  : '000';
        $lastCode = $lastPond ? $lastPond->code : '---';

        // revisi step 1
        $regencies = Regency::orderBy('regency_name')->get(['id', 'regency_name']);
        $allSubdistricts = Subdistrict::orderBy('subdistrict_name')
                            ->get(['id', 'subdistrict_name', 'regency_id']);

        $allVillages = Village::orderBy('village_name')
                            ->get(['id', 'village_name', 'subdistrict_id']);

        return view('inspektur.registration.steps.step1', compact('lastReg','lastCode', 'regencies', 'allSubdistricts', 'allVillages'));
    }

    public function store(Request $request)
    {
        // === VALIDASI INPUT ===
        $validated = $request->validate([
            'nama_tambak' => 'required|string',
            'luas' => 'required|numeric',
            'kabupaten' => 'required|string',
            'id_kecamatan' => 'required|exists:subdistricts,id',
            'desa' => 'required|string',
            'status_kepemilikan' => 'required|string',
            'tanggal_sewa_mulai' => 'nullable|date',
            'tanggal_sewa_selesai' => 'nullable|date',
            'status_tanah' => 'required|string',
            'status_tanah_lainnya' => 'nullable|string',
            'sejarah_lahan' => 'required|string',
            'nama_petani' => 'required|string',
            'alamat' => 'required|string',
            'no_tlp' => 'nullable|string',
            'hp' => 'nullable|string',
            'nama_anemer' => 'nullable|string',
            'nama_pendega' => 'nullable|string',
            'rencana_panen' => 'nullable|string',
            'umur_udang' => 'nullable|string',
            'rencana_jual' => 'nullable|string',
            'rencana_jual_lainnya' => 'nullable|string',
            'jenis' => 'array',
            'jumlah' => 'array',
            'bulan_tahun' => 'array',
            'tanggal' => 'required|date',
            'ttd' => 'nullable|string',
            'foto_ktp' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto_petani' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto_npwp' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // === KEMBALIKAN NOTIF SUKSES DAN ARAHKAN KE STEP 2 ===
        return redirect()->route('registration.step2.create')->with([
            'success' => 'Data berhasil divalidasi. Silakan lanjut ke langkah berikutnya.',
        ]);
    }

}
