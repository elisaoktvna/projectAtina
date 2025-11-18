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
        $query = Subdistrict::with('regency');

        // Filter nama kecamatan
        if ($request->filled('subdistrict_name')) {
            $query->where('subdistrict_name', 'like', '%' . $request->subdistrict_name . '%');
        }

        // Jumlah data per halaman (default 10)
        $perPage = $request->input('per_page', 15);

        // Pagination + bawa parameter ke halaman berikut
        $subdistricts = $query->orderBy('subdistrict_name', 'asc')
            ->paginate($perPage)
            ->appends($request->all());

        return view('inspektur.kecamatan.kecamatan', compact('subdistricts'));
    }

    public function create()
    {
        $regencies = Regency::all();
        return view('inspektur.kecamatan.addkecamatan', compact('regencies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'regency_id' => 'required|exists:regencies,id',
            'subdistrict_name' => 'required|string|max:255',
        ]);

        Subdistrict::create($request->only(['regency_id', 'subdistrict_name']));

        return redirect()->route('kecamatan.index')->with('success', 'Kecamatan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kecamatan = Subdistrict::findOrFail($id);
        $regencies = Regency::all();
        return view('inspektur.kecamatan.editkecamatan', compact('kecamatan', 'regencies'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'regency_id' => 'required|exists:regencies,id',
            'subdistrict_name' => 'required|string|max:255',
        ]);

        $kecamatan = Subdistrict::findOrFail($id);
        $kecamatan->update($request->only(['regency_id', 'subdistrict_name']));

        return redirect()->route('kecamatan.index')->with('success', 'Kecamatan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Subdistrict::findOrFail($id)->delete();
        return redirect()->route('kecamatan.index')->with('success', 'Data kecamatan berhasil dihapus.');
    }
}
