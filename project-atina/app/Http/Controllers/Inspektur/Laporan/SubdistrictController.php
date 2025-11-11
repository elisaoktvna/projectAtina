<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use App\Models\Subdistrict;
use App\Models\Regency;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SubdistrictController extends Controller
{
    /**
     * Tampilkan daftar kecamatan dengan filter & pagination
     */
    public function index(Request $request)
    {
        // Query dasar dengan relasi kabupaten
        $query = Subdistrict::with('regency');

        // Filter pencarian berdasarkan nama kecamatan
        if ($request->filled('subdistrict_name')) {
            $query->where('subdistrict_name', 'like', '%' . $request->subdistrict_name . '%');
        }

        // Ambil jumlah per halaman dari request (default 10)
        $perPage = $request->input('per_page', 10);

        // Pagination
        $subdistricts = $query->orderBy('subdistrict_name', 'asc')->paginate($perPage);

        // Agar parameter pencarian & per_page tetap terbawa ke pagination berikutnya
        $subdistricts->appends($request->all());

        return view('inspektur.kecamatan.kecamatan', compact('subdistricts'));
    }

    /**
     * Form tambah kecamatan
     */
    public function create()
    {
        $regencies = Regency::all();
        return view('inspektur.kecamatan.addkecamatan', compact('regencies'));
    }

    /**
     * Simpan data kecamatan baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'regency_id' => 'required|exists:regencies,id',
            'subdistrict_name' => 'required|string|max:255',
        ]);

        Subdistrict::create([
            'regency_id' => $request->regency_id,
            'subdistrict_name' => $request->subdistrict_name,
        ]);

        return redirect()->route('kecamatan.index')->with('success', 'Kecamatan berhasil ditambahkan.');
    }

    /**
     * Form edit kecamatan
     */
    public function edit($id)
    {
        $kecamatan = Subdistrict::findOrFail($id);
        $regencies = Regency::all();

        return view('inspektur.kecamatan.editkecamatan', compact('kecamatan', 'regencies'));
    }

    /**
     * Update data kecamatan
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'regency_id' => 'required|exists:regencies,id',
            'subdistrict_name' => 'required|string|max:255',
        ]);

        $kecamatan = Subdistrict::findOrFail($id);
        $kecamatan->update([
            'regency_id' => $request->regency_id,
            'subdistrict_name' => $request->subdistrict_name,
        ]);

        return redirect()->route('kecamatan.index')->with('success', 'Kecamatan berhasil diperbarui.');
    }

    /**
     * Hapus data kecamatan
     */
    public function destroy($id)
    {
        $kecamatan = Subdistrict::findOrFail($id);
        $kecamatan->delete();

        return redirect()->route('kecamatan.index')->with('success', 'Data kecamatan berhasil dihapus.');
    }
}
