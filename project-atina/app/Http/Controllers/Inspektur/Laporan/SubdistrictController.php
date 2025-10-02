<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use App\Models\Subdistrict;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SubdistrictController extends Controller
{
    public function index(Request $request)
    {
        // Query dasar
        $query = Subdistrict::query();

        // Jika ada input pencarian
        if ($request->filled('subdistrict_name')) {
            $query->where('subdistrict_name', 'like', '%' . $request->subdistrict_name . '%');
        }

        // Ambil hasil data (boleh pakai paginate kalau mau)
        $data = $query->get();

        return view('inspektur.kecamatan.kecamatan', compact('data'));
    }


    // Form tambah
    public function create()
    {
        return view('inspektur.kecamatan.addkecamatan');
    }

    // Simpan data
    public function store(Request $request)
    {
        $request->validate([
            'subdistrict_name' => 'required'
        ]);

        Subdistrict::create([
            'subdistrict_name' => $request->subdistrict_name
        ]);

        return redirect()->route('kecamatan.index')->with('success', 'Kecamatan berhasil ditambahkan');
    }

    // Form edit
    public function edit($id)
    {
        $kecamatan = \App\Models\Subdistrict::findOrFail($id);
        return view('inspektur.kecamatan.editkecamatan', compact('kecamatan'));

    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'subdistrict_name' => 'required'
        ]);

        $kecamatan = Subdistrict::findOrFail($id);
        $kecamatan->update([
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
