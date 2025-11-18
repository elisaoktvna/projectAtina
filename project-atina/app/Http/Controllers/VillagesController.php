<?php

namespace App\Http\Controllers;

use App\Models\Regency;
use App\Models\Village;
use App\Models\Subdistrict;
use Illuminate\Http\Request;

class VillagesController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $villages = Village::with('subdistrict')->paginate($perPage);

        return view('Inspektur.villages.index', compact('villages'));
    }

    public function create()
    {
        $regencies = Regency::all();
        return view('Inspektur.villages.create', compact('regencies'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'subdistrict_id' => 'required',
            'village_name' => 'required|string|max:255',
        ]);

        Village::create($request->all());
        return redirect()->route('villages.index')->with('success', 'Desa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $village = Village::findOrFail($id);
        $subdistricts = Subdistrict::all();
        return view('Inspektur.villages.edit', compact('village', 'subdistricts'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'subdistrict_id' => 'required',
            'village_name' => 'required|string|max:255',
        ]);

        $village = Village::findOrFail($id);
        $village->update($request->all());
        return redirect()->route('villages.index')->with('success', 'Desa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $village = Village::findOrFail($id);
        $village->delete();
        return redirect()->route('villages.index')->with('success', 'Desa berhasil dihapus!');
    }

    public function getSubdistricts($regency_id)
    {
        $subdistricts = Subdistrict::where('regency_id', $regency_id)->get();
        return response()->json($subdistricts);
    }
}
