<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use Illuminate\Http\Request;
use App\Models\SupportingInput;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SupportingInputExport;

class SupportingInputController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');   // value dari input pencarian
        $perPage = $request->input('per_page', 15);

        $query = SupportingInput::with('pond.registration');

        // Filter pencarian (kode atau nama tambak)
        if ($search) {
            $query->whereHas('pond', function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name_of_farm', 'like', "%{$search}%");
            });
        }

        // Pagination
        $data = $query->orderBy('date', 'desc')
                      ->paginate($perPage)
                      ->appends($request->all());

        return view('inspektur.laporan.bahan-penunjang', compact('data'));
    }

    public function exportExcel(Request $request)
    {
        $code = $request->query('code');
        return Excel::download(new SupportingInputExport($code), 'laporan_bahan_penunjang_'.date('Y-m-d').'.xlsx');
    }
}
