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
        $search = $request->input('code');
        $perPage = $request->input('per_page', 10);

        $query = SupportingInput::with('pond.registration');

        // Filter berdasarkan kode tambak
        if ($search) {
            $query->whereHas('pond', function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%");
            });
        }

        $data = $query->orderBy('date', 'desc')->paginate($perPage);
        $data->appends($request->all());

        return view('inspektur.laporan.bahan-penunjang', compact('data'));
    }

    public function exportExcel(Request $request)
    {
        $code = $request->query('code');
        return Excel::download(new SupportingInputExport($code), 'laporan_bahan_penunjang_'.date('Y-m-d').'.xlsx');
    }
}
