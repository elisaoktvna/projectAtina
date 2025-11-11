<?php

namespace App\Http\Controllers;

use App\Models\Regency;
use Illuminate\Http\Request;

class RegencyController extends Controller
{

    public function index(Request $request)
    {
        $query = Regency::query();

        if ($request->filled('regency_name')) {
            $query->where('regency_name', 'like', '%' . $request->regency_name . '%');
        }

        $perPage = $request->input('per_page', 10);
        $regencies = $query->orderBy('regency_name', 'asc')->paginate($perPage);
        $regencies->appends($request->all());

        return view('inspektur.regencies.index', compact('regencies'));
    }

    public function create()
    {
        return view('inspektur.regencies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'regency_name' => 'required|string|max:255'
        ]);

        Regency::create($request->all());

        return redirect()->route('regencies.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $regency = Regency::findOrFail($id);
        return view('inspektur.regencies.edit', compact('regency'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'regency_name' => 'required|string|max:255'
        ]);

        $regency = Regency::findOrFail($id);
        $regency->update($request->all());

        return redirect()->route('regencies.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $regency = Regency::findOrFail($id);
        $regency->delete();

        return redirect()->route('regencies.index')->with('success', 'Data berhasil dihapus');
    }
}
