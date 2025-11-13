<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Inspection;
use App\Models\Registration;
use App\Models\HarvestMonitor;

class ApprovalCountComposer
{
    /**
     * Menjalankan logika saat view 'header' di-render.
     *
     * @param  \Illuminate\View\View  $view
     * @return void
     */
    public function compose(View $view)
    {
        // Default (jika user belum login atau bukan role-nya)
        $totalPending = 0;
        $registrationCount = 0;
        $inspectionCount = 0;
        $harvestCount = 0;

        if (Auth::check()) {
            $user = Auth::user();
            $roleName = $user->role->name ?? ''; // Menggunakan ->name sesuai klarifikasi Anda

            // Hanya jalankan query jika user adalah Admin atau Approver
            if ($roleName === 'inspektur_admin' || $roleName === 'inspektur_approved') {

                // 1. Hitung Pendaftaran Pending (dari migration Anda: 'pending_approval')
                // Pastikan Anda "use App\Models\Registration;" di atas
                $registrationCount = Registration::where('status', 'pending_approval')->count();

                // 2. Hitung Inspeksi Pending (dari model Anda: 'pending')
                $inspectionCount = Inspection::where('status', 'pending')->count();

                // 3. Hitung Panen Pending (dari model Anda: 'pending')
                // Pastikan Anda "use App\Models\HarvestMonitor;" di atas
                $harvestCount = HarvestMonitor::where('status', 'pending')->count();

                // 4. Hitung Total
                $totalPending = $registrationCount + $inspectionCount + $harvestCount;
            }
        }

        // Kirim semua variabel ini ke 'header.blade.php'
        $view->with(compact('totalPending', 'registrationCount', 'inspectionCount', 'harvestCount'));
    }
}
