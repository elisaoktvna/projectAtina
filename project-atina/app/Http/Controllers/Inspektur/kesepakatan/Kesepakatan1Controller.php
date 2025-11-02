<?php

namespace App\Http\Controllers\Inspektur\kesepakatan;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;

class Kesepakatan1Controller extends Controller
{
    public function index(Request $request)
    {
        $data = $request->session()->get('kesepakatan_data', []);
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan1');
    }

    public function store(Request $request)
    {
        $data_lama = $request->session()->get('kesepakatan_data', []);
        $data_baru = $request->except('_token', 'action');
        $data_lengkap = array_merge($data_lama, $data_baru);
        $request->session()->put('kesepakatan_data', $data_lengkap);

        return redirect()->route('kesepakatan2.index2');
    }

    // 2
    public function index2(Request $request)
    {
        $data = $request->session()->get('kesepakatan_data', []);
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan2');
    }

    public function store2(Request $request)
    {
        $data_lama = $request->session()->get('kesepakatan_data', []);
        $data_baru = $request->except('_token', 'action');
        $data_lengkap = array_merge($data_lama, $data_baru);
        $request->session()->put('kesepakatan_data', $data_lengkap);

        return redirect()->route('kesepakatan3.index3');
    }

    // 3
    public function index3(Request $request)
    {
        $data = $request->session()->get('kesepakatan_data', []);
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan3');
    }

    public function store3(Request $request)
    {
        $data_lama = $request->session()->get('kesepakatan_data', []);
        $data_baru = $request->except('_token', 'action');
        $data_lengkap = array_merge($data_lama, $data_baru);
        $request->session()->put('kesepakatan_data', $data_lengkap);

        return redirect()->route('kesepakatan4.index4');
    }

    // 4
    public function index4(Request $request)
    {
        $data = $request->session()->get('kesepakatan_data', []);
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan4');
    }
    public function store4(Request $request)
    {
        $data_lama = $request->session()->get('kesepakatan_data', []);
        $data_baru = $request->except('_token', 'action');
        $data_lengkap = array_merge($data_lama, $data_baru);
        $request->session()->put('kesepakatan_data', $data_lengkap);

        return redirect()->route('kesepakatan5.index5');
    }

    // 5
    public function index5(Request $request)
    {
        $data = $request->session()->get('kesepakatan_data', []);
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan5');
    }

    public function store5(Request $request)
    {
        $data_lama = $request->session()->get('kesepakatan_data', []);
        $data_baru = $request->except('_token', 'action');
        $data_lengkap = array_merge($data_lama, $data_baru);
        $request->session()->put('kesepakatan_data', $data_lengkap);

        return redirect()->route('kesepakatan6.index6');
    }

    // 6
    public function index6(Request $request)
    {
        $data = $request->session()->get('kesepakatan_data', []);
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan6');
    }

    public function store6(Request $request)
    {
        $data_lama = $request->session()->get('kesepakatan_data', []);
        $data_baru = $request->except('_token', 'action');
        $data_lengkap = array_merge($data_lama, $data_baru);
        $request->session()->put('kesepakatan_data', $data_lengkap);

        return redirect()->route('kesepakatan7.index7');
    }


    // 7 (Final Step)
    public function index7(Request $request)
    {
        $data = $request->session()->get('kesepakatan_data', []);
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan7', compact('data'));
    }

    public function store7(Request $request)
    {
        if ($request->action === 'back') {
            return redirect()->route('kesepakatan6.index6');
        }

        if ($request->action === 'save') {
            $data_lama = $request->session()->get('kesepakatan_data', []);
            $data_baru = $request->except('_token', 'action');

            // 3. GABUNGKAN SEMUA DATA (Hasilnya adalah Array)
            $data = array_merge($data_lama, $data_baru);
            // PENTING: $data['ttd_petambak'] sekarang berisi string "data:image/png;base64,..."


            // --- BAGIAN INI DIHAPUS SEMUA ---
            // Kita tidak perlu lagi membuat folder 'temp'
            // Kita tidak perlu lagi memproses $fields
            // Kita tidak perlu lagi menyimpan file sementara ($temp_files)
            // Alasannya: Data Base64 sudah siap dipakai.


            // 5. Kirim data LENGKAP (sebagai Array) ke view PDF
            $pdf = Pdf::loadView(
                'inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.index',
                compact('data') // $data (berisi Base64) dikirim ke view
            )->setPaper('a4', 'landscape');

            // Hapus juga bagian 'unlink' file sementara, karena sudah tidak ada

            $request->session()->forget('kesepakatan_data');

            return $pdf->stream('kesepakatan-budidaya.pdf');
        }

        return redirect()->back();
    }
}
