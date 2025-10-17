<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use App\Models\Subdistrict;
use App\Models\Regency;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SubdistrictController extends Controller
{
    public function index(Request $request)
    {
        // Query dasar dengan relasi kabupaten
        $query = Subdistrict::with('regency');

        // Jika ada input pencarian
        if ($request->filled('subdistrict_name')) {
            $query->where('subdistrict_name', 'like', '%' . $request->subdistrict_name . '%');
        }

        // Ambil hasil data
        $data = $query->get();

        return view('inspektur.kecamatan.kecamatan', compact('data'));
    }

    // Form tambah
    public function create()
    {
        $regencies = Regency::all();
        return view('inspektur.kecamatan.addkecamatan', compact('regencies'));
    }


    // Simpan data
    public function store(Request $request)
    {
        $request->validate([
            'regency_id' => 'required',
            'subdistrict_name' => 'required|string|max:255',
        ]);

        \App\Models\Subdistrict::create([
            'regency_id' => $request->regency_id,
            'subdistrict_name' => $request->subdistrict_name,
        ]);

        return redirect()->route('kecamatan.index')->with('success', 'Kecamatan berhasil ditambahkan.');
    }

    // Form edit
    public function edit($id)
    {
        $kecamatan = Subdistrict::findOrFail($id);
        $regencies = Regency::all();

        return view('inspektur.kecamatan.editkecamatan', compact('kecamatan', 'regencies'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'regency_id' => 'required|exists:regencies,id',
            'subdistrict_name' => 'required'
        ]);

        $kecamatan = Subdistrict::findOrFail($id);
        $kecamatan->update([
            'regency_id' => $request->regency_id,
            'subdistrict_name' => $request->subdistrict_name
        ]);

        return redirect()->route('kecamatan.index')->with('success', 'Kecamatan berhasil diupdate');
    }

    // Hapus data
    public function destroy($id)
    {
        $kecamatan = \App\Models\Subdistrict::findOrFail($id);
        $kecamatan->delete();
        return redirect()->route('kecamatan.index')->with('success', 'Data kecamatan berhasil dihapus.');
    }
}
