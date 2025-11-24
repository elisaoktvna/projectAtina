<?php

use App\Models\Pond;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\RegencyController;
use App\Http\Controllers\VillagesController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PercobaanController;
use App\Http\Controllers\MonitoringPanenController;
use App\Http\Controllers\Approval\ApprovalController;
use App\Http\Controllers\Inspektur\DashboardController;
use App\Http\Controllers\Inspektur\Laporan\PondController;
use App\Http\Controllers\Inspektur\Laporan\FarmerController;
use App\Http\Controllers\Inspektur\Setting\ProfileController;
use App\Http\Controllers\Inspektur\Setting\SupportController;
use App\Http\Controllers\Inspektur\Pengguna\PenggunaController;
use App\Http\Controllers\Inspektur\Laporan\MasterListController;
use App\Http\Controllers\Inspektur\Registration\Step1Controller;
use App\Http\Controllers\Inspektur\Registration\Step2Controller;
use App\Http\Controllers\Inspektur\Registration\Step3Controller;
use App\Http\Controllers\Inspektur\Registration\Step4Controller;
use App\Http\Controllers\Inspektur\Registration\Step5Controller;
use App\Http\Controllers\Inspektur\Registration\Step6Controller;
use App\Http\Controllers\Inspektur\Registration\Step7Controller;
use App\Http\Controllers\Inspektur\Registration\Step8Controller;
use App\Http\Controllers\Inspektur\Registration\Step9Controller;
use App\Http\Controllers\Inspektur\Inspeksi\InspectionController;
use App\Http\Controllers\Inspektur\Laporan\SubdistrictController;
use App\Http\Controllers\Inspektur\Registration\Step10Controller;
use App\Http\Controllers\Inspektur\Pengguna\PasswordResetController;
use App\Http\Controllers\Inspektur\Laporan\SupportingInputController;
use App\Http\Controllers\Inspektur\kesepakatan\Kesepakatan1Controller;
use App\Http\Controllers\Inspektur\Laporan\ShrimpSeedSpreadController;
use App\Http\Controllers\Inspektur\Registration\RegistrationController;
use App\Http\Controllers\Inspektur\Laporan\MilkfishSeedSpreadController;
use App\Http\Controllers\Inspektur\Produktivitas\ProductivityController;
use App\Http\Controllers\Inspektur\Inspeksi\InspectionApprovalController;
use App\Http\Controllers\Inspektur\Inspeksi\LembarKerjaInspeksiController;
use App\Http\Controllers\Inspektur\Registration\RegistrationPdfController;
use App\Http\Controllers\Inspektur\Laporan\OtherSpeciesSeedSpreadController;
use App\Http\Controllers\Inspektur\MonitoringPanen\HarvestMonitorController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', function () {
    return view('landingPage.index');
});

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/inspektur', [DashboardController::class, 'index'])->name('dashboard.inspektur');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::controller(PasswordResetController::class)->group(function () {

    Route::get('forgot-password', 'showLinkRequestForm')->name('password.request');


    Route::post('forgot-password', 'sendResetLinkEmail')->name('password.email');


    Route::get('reset-password/{token}', 'showResetForm')->name('password.reset');


    Route::post('reset-password', 'resetPassword')->name('password.update');
});

Route::middleware(['auth', 'role:inspektur_admin,inspektur_petugas'])->group(function () {
    Route::prefix('registration')->name('registration.')->group(function () {
        // halaman utama (stepper + overview)
        Route::get('/start', [RegistrationController::class, 'start'])->name('start');
        Route::get('/', [RegistrationController::class, 'index'])->name('index');

        // step 1
        Route::get('/step1', [Step1Controller::class, 'create'])->name('step1.create');
        Route::post('/step1', [Step1Controller::class, 'store'])->name('step1.store');
        // === API untuk AJAX cek reg & code ===
        Route::get('/cek-reg', function (Request $request) {
            $exists = Pond::where('reg', strtoupper($request->reg))->exists();
            return response()->json(['exists' => $exists]);
        })->name('cek-reg');

        Route::get('/cek-code', function (Request $request) {
            $exists = Pond::where('code', strtoupper($request->code))->exists();
            return response()->json(['exists' => $exists]);
        })->name('cek-code');

        // === API untuk hapus draft kalau reject ===
        Route::get('/check-rejected-code', function () {
            $rejectedPond = Pond::whereHas('statuses', function ($q) {
                $q->where('status', 'rejected');
            })->latest()->first();

            return response()->json([
                'rejected_code' => $rejectedPond?->code
            ]);
        })->name('check-rejected-code');

        // end step 1

        // step 2
        Route::get('/step2', [Step2Controller::class, 'create'])->name('step2.create');
        Route::post('/step2', [Step2Controller::class, 'store'])->name('step2.store');

        // step 3
        Route::get('/step3', [Step3Controller::class, 'create'])->name('step3.create');
        Route::post('/step3', [Step3Controller::class, 'store'])->name('step3.store');

        // step 4
        Route::get('/step4', [Step4Controller::class, 'create'])->name('step4.create');
        Route::post('/step4', [Step4Controller::class, 'store'])->name('step4.store');

        // step 5
        Route::get('/step5', [Step5Controller::class, 'create'])->name('step5.create');
        Route::post('/step5', [Step5Controller::class, 'store'])->name('step5.store');

        // step 6
        Route::get('/step6', [Step6Controller::class, 'create'])->name('step6.create');
        Route::post('/step6', [Step6Controller::class, 'store'])->name('step6.store');

        // step 7
        Route::get('/step7', [Step7Controller::class, 'create'])->name('step7.create');
        Route::post('/step7', [Step7Controller::class, 'store'])->name('step7.store');

        // step 8
        Route::get('/step8', [Step8Controller::class, 'create'])->name('step8.create');
        Route::post('/step8', [Step8Controller::class, 'store'])->name('step8.store');

        // step 9
        Route::get('/step9', [Step9Controller::class, 'create'])->name('step9.create');
        Route::post('/step9', [Step9Controller::class, 'store'])->name('step9.store');

        // step 10
        Route::get('/step10', [Step10Controller::class, 'create'])->name('step10.create');
        Route::post('/step10', [Step10Controller::class, 'store'])->name('step10.store');

        // --- Rute Aksi Final ---
        // URL: /registration/finalize (Method: POST)
        Route::post('/finalize', [RegistrationController::class, 'finalize'])->name('finalize');

        // Daftarkan route reverse-geocode hanya saat aplikasi tidak berjalan di console
        // (mencegah side-effect saat Artisan menjalankan perintah seperti cache:clear)
        if (!app()->runningInConsole()) {
            Route::get('/reverse-geocode', function (Request $request) {

                $lat = $request->query('lat');
                $lon = $request->query('lon');

                // Ganti dengan email Anda, ini wajib oleh OSM
                $email = 'elisaoktaviana985@@gmail.com';

                $response = Http::withHeaders([
                    // INI ADALAH KUNCI UNTUK MEMPERBAIKI ERROR 403
                    'User-Agent' => 'AplikasiInspeksi/1.0 (' . $email . ')'
                ])->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2', // jsonv2 lebih simpel
                    'lat' => $lat,
                    'lon' => $lon,
                ]);

                if ($response->successful()) {
                    return $response->json(); // Kirim datanya kembali ke JavaScript
                }

                // Jika gagal, kirim error
                return response()->json(['error' => 'Gagal mengambil alamat dari OSM'], 500);
            });
        }

    });
});
// end

// approval
// Ganti grup route approval Anda menjadi seperti ini
Route::middleware(['auth', 'role:inspektur_admin,inspektur_approved'])->group(function () {
    Route::prefix('approval')->name('approval.')->group(function () {
        Route::get('/', [ApprovalController::class, 'index'])->name('index');

        // Route BARU untuk menampilkan halaman detail (read-only)
        Route::get('/{registration}/detail', [ApprovalController::class, 'detail'])->name('detail');

        // Route BARU untuk menampilkan form approval
        Route::get('/{registration}/approve-form', [ApprovalController::class, 'showApproveForm'])->name('showApproveForm');

        // Route untuk MEMPROSES approval
        Route::post('/{registration}/approve', [ApprovalController::class, 'approve'])->name('approve');

        // Route untuk MEMPROSES penolakan
        Route::post('/{registration}/reject', [ApprovalController::class, 'reject'])->name('reject');

        Route::get('/search', [ApprovalController::class, 'search'])->name('search');

    });

});

Route::middleware(['auth', 'role:inspektur_admin'])->group(function () {
    Route::prefix('kecamatan')->name('kecamatan.')->group(function () {
        Route::get('/', [SubdistrictController::class, 'index'])->name('index');
        Route::get('/add', [SubdistrictController::class, 'create'])->name('create');
        Route::post('/', [SubdistrictController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [SubdistrictController::class, 'edit'])->name('edit');
        Route::put('/{id}', [SubdistrictController::class, 'update'])->name('update');
        Route::delete('/{id}', [SubdistrictController::class, 'destroy'])->name('destroy');
    });
});

Route::middleware(['auth', 'role:inspektur_admin,inspektur_approved,inspektur_petugas'])->group(function () {
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/masterlist', [MasterListController::class, 'index'])->name('masterlist.index');
        // [TAMBAHKAN BARIS INI] - Untuk mengambil data histori tebar benih
        Route::get('/laporan/masterlist/riwayat/{pond}/{type}', [MasterListController::class, 'showHistory'])->name('laporan.masterlist.showHistory');
        Route::get('/milkfish-seed-spread', [MilkfishSeedSpreadController::class, 'index'])->name('milkfish.index');
        Route::get('/shrimp-seed-spread', [ShrimpSeedSpreadController::class, 'index'])->name('shrimp.index');
        Route::get('/pond', [PondController::class, 'index'])->name('pond.index');
        Route::get('/farmer', [FarmerController::class, 'index'])->name('farmer.index');
        Route::get('/other-species-seed-spread', [OtherSpeciesSeedSpreadController::class, 'index'])->name('otherspecies.index');
        Route::get('/supporting-input', [SupportingInputController::class, 'index'])->name('supportinginput.index');

        Route::get('/produktifitas', [ProductivityController::class, 'index'])->name('produktifitas.index');

        // route export
        Route::get('/export/excel', [MasterListController::class, 'exportExcel'])->name('exportExcel');
        Route::get('/pond/export-excel', [PondController::class, 'exportExcel'])->name('pond.exportExcel');
        Route::get('/farmer/export-excel', [FarmerController::class, 'exportExcel'])->name('farmer.exportExcel');
        Route::get('/shrimp-seed-spread/export-excel', [ShrimpSeedSpreadController::class, 'exportExcel'])->name('shrimp.exportExcel');
        Route::get('milkfish/export-excel', [MilkfishSeedSpreadController::class, 'exportExcel'])->name('milkfish.exportExcel');

        Route::get('/other-species-seed-spread/export-excel', [OtherSpeciesSeedSpreadController::class, 'exportExcel'])->name('otherspecies.exportExcel');
        Route::get('/supporting-input/export-excel', [SupportingInputController::class, 'exportExcel'])->name('supportinginput.exportExcel');
        // pdf
        Route::get('/export/pdf', [MasterListController::class, 'exportPdf'])->name('exportPdf');

    });
});


// percobaan
Route::middleware(['auth', 'role:inspektur_admin,inspektur_approved,inspektur_petugas'])->group(function () {
    Route::get('/lembar-kerja', [PercobaanController::class, 'index'])->name('ponds.index');
    // RUTE BARU: Untuk melihat PDF berdasarkan kode tambak
    Route::get('/ponds/{code}/pdf', [PercobaanController::class, 'viewPdf'])->name('ponds.view-pdf');
    Route::get('/ponds/{code}/pdfbudidaya', [PercobaanController::class, 'viewPdfBudidaya'])->name('ponds.view-pdf-budidaya');

    Route::get('/lembar-kerja-inspeksi', [LembarKerjaInspeksiController::class, 'index'])->name('lembar-kerja.inspeksi.index');
    Route::get('/lembar-kerja-inspeksi/{pond}', [LembarKerjaInspeksiController::class, 'show'])->name('lembar-kerja.inspeksi.show');
    Route::get('/lembar-kerja-inspeksi/pdf/{inspection}', [LembarKerjaInspeksiController::class, 'viewPdf'])->name('lembar-kerja.inspeksi.pdf');

});

// dst sampai step10
Route::middleware(['auth', 'role:inspektur_admin,inspektur_petugas'])->group(function () {

    // mulai inpeksi
    Route::prefix('inspeksi')->name('inspeksi.')->group(function () {
        Route::get('/inspeksi', [InspectionController::class, 'index'])->name('index');
        Route::get('/start', [InspectionController::class, 'start'])->name('start');

        // Route untuk menampilkan halaman form step 1, 2, dan 3
        Route::get('/step1', [InspectionController::class, 'createStep1'])->name('step1.create');
        Route::get('/step2', [InspectionController::class, 'createStep2'])->name('step2.create');
        Route::get('/step3', [InspectionController::class, 'createStep3'])->name('step3.create');

        // Route khusus untuk AJAX call dari frontend (Select2)
        // URL-nya akan menjadi: /inspeksi/get-pond-details
        Route::get('/get-pond-details', [InspectionController::class, 'getPondDetails'])->name('getPondDetails');

        // Nanti Anda bisa tambahkan route POST untuk menyimpan data final di sini
        Route::post('/', [InspectionController::class, 'store'])->name('store');
    });
    // end


Route::middleware(['auth', 'role:inspektur_admin,inspektur_petugas'])->group(function () {
    //Kesepakatan Standar 1
    Route::get('/kesepakatan', [Kesepakatan1Controller::class, 'index'])->name('kesepakatan.index');
    Route::post('/kesepakatan/pdf', [Kesepakatan1Controller::class, 'store'])->name('kesepakatan1.store');

    // 2
    Route::get('/kesepakatan2', [Kesepakatan1Controller::class, 'index2'])->name('kesepakatan2.index2');
    Route::post('/kesepakatan2/pdf', [Kesepakatan1Controller::class, 'store2'])->name('kesepakatan2.store2');

    // 3
    Route::get('/kesepakatan3', [Kesepakatan1Controller::class, 'index3'])->name('kesepakatan3.index3');
    Route::post('/kesepakatan3/pdf', [Kesepakatan1Controller::class, 'store3'])->name('kesepakatan3.store3');

    // 4
    Route::get('/kesepakatan4', [Kesepakatan1Controller::class, 'index4'])->name('kesepakatan4.index4');
    Route::post('/kesepakatan4/pdf', [Kesepakatan1Controller::class, 'store4'])->name('kesepakatan4.store4');

    //5
    Route::get('/kesepakatan5', [Kesepakatan1Controller::class, 'index5'])->name('kesepakatan5.index5');
    Route::post('/kesepakatan5/pdf', [Kesepakatan1Controller::class, 'store5'])->name('kesepakatan5.store5');

    //6
    Route::get('/kesepakatan6', [Kesepakatan1Controller::class, 'index6'])->name('kesepakatan6.index6');
    Route::post('/kesepakatan6/pdf', [Kesepakatan1Controller::class, 'store6'])->name('kesepakatan6.store6');

    //7
    Route::get('/kesepakatan7', [Kesepakatan1Controller::class, 'index7'])->name('kesepakatan7.index7');
    Route::post('/kesepakatan7/pdf', [Kesepakatan1Controller::class, 'store7'])->name('kesepakatan7.store7');
});





Route::middleware(['auth', 'role:inspektur_admin'])->prefix('inspektur')->group(function () {
    // ... rute admin lain
    Route::resource('pengguna', PenggunaController::class);
});

Route::resource('regencies', RegencyController::class)->except(['show']);

Route::resource('villages', VillagesController::class)->except(['show']);
Route::get('/get-subdistricts/{regency_id}', [App\Http\Controllers\VillagesController::class, 'getSubdistricts']);



});

Route::middleware(['auth', 'role:inspektur_admin,inspektur_approved'])->group(function () {
    Route::prefix('inspeksi-approval')->name('inspeksi.approval.')->group(function () {
        // Menampilkan daftar laporan yang butuh persetujuan (status='pending')
        // URL: /inspeksi-approval
        Route::get('/', [InspectionApprovalController::class, 'index'])->name('index');

        // Menampilkan halaman detail satu laporan untuk ditinjau
        // URL: /inspeksi-approval/123/review (123 adalah ID inspeksi)
        Route::get('/{inspection}/review', [InspectionApprovalController::class, 'show'])->name('show');

        // Route untuk memproses persetujuan (saat tombol 'Approve' diklik)
        // URL: /inspeksi-approval/123/approve
        Route::post('/{inspection}/process', [InspectionApprovalController::class, 'processApproval'])->name('process');

        // Route untuk memproses penolakan
        // URL: /inspeksi-approval/123/reject
        Route::post('/{inspection}/reject', [InspectionApprovalController::class, 'reject'])->name('reject');

        Route::get('/search', [InspectionApprovalController::class, 'search'])->name('search');
    });
});

// kesepakatan Standar2
Route::get('/registration/step9/preview', [RegistrationController::class, 'previewStep9'])
    ->name('registration.step9.preview');


//route baru
// Route::post('/registration/preview-pdf', [RegistrationPdfController::class, 'preview'])
//     ->name('registration.previewPdf');

// monitoring panen
Route::get('/monitoringpanen', [MonitoringPanenController::class, 'index'])->name('monitoringpanen.index');
Route::get('/rekap-panen-tambak', [MonitoringPanenController::class, 'rekappanen'])->name('rekappanen.rekap');


Route::prefix('harvest')->name('harvest.')->middleware(['auth'])->group(function () {

    // TAHAP 0: Daftar Tambak untuk Memulai (Langkah 10)
    Route::get('/ponds', [HarvestMonitorController::class, 'indexPonds'])->name('ponds.index');

    // TAHAP 1: Form Pernyataan (Langkah 9)
    Route::get('/ponds/{pond}/create-statement', [HarvestMonitorController::class, 'createStatement'])->name('statement.create');
    Route::post('/ponds/{pond}/store-statement', [HarvestMonitorController::class, 'storeStatement'])->name('statement.store');

    // TAHAP 2: Approval Manajer (Langkah 11)
   Route::get('/approval', [HarvestMonitorController::class, 'indexApproval'])->name('approval.index');
    Route::get('/approval/{harvest}', [HarvestMonitorController::class, 'showApproval'])->name('approval.show');
    Route::post('/{harvest}/approve', [HarvestMonitorController::class, 'approve'])->name('approve');


    // TAHAP 3: Input Hasil Panen (Langkah 12)
    Route::get('/input-result', [HarvestMonitorController::class, 'indexInput'])->name('input.index');
    Route::get('/{harvest}/edit-result', [HarvestMonitorController::class, 'editInput'])->name('input.edit');
    Route::put('/{harvest}/update-result', [HarvestMonitorController::class, 'updateInput'])->name('input.update');

    // --- [BARU] TAHAP 3.1: Input Hasil Panen (Langkah 12) - Versi BATCH V2 ---
    Route::get('/input-result/v2', [HarvestMonitorController::class, 'indexInputBatchV2'])->name('input.index_v2');
    Route::get('/{harvest}/edit-result/v2', [HarvestMonitorController::class, 'editInputBatchV2'])->name('input.edit_v2');
    Route::put('/{harvest}/update-result/v2', [HarvestMonitorController::class, 'updateInputBatch'])->name('input.update_batch');

    // TAHAP 4: Master Data Panen (Langkah 13)
    Route::get('/master-data', [HarvestMonitorController::class, 'indexMaster'])->name('master.index');

    Route::get('/{harvest}/export-pdf', [HarvestMonitorController::class, 'exportPdf'])->name('export_pdf');
});

Route::middleware(['auth'])->group(function () {
    // ...

    // Rute untuk menampilkan halaman profil
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    // Rute untuk memproses ganti password
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Mungkin Anda juga butuh rute untuk update data profil (nama, foto)
   Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
});

Route::post('/support/send', [SupportController::class, 'send'])
      ->name('support.send')
      ->middleware('auth');


// untuk menguji saja ini tidak dipakai
Route::get('/monitoring-panen/preview', [MonitoringPanenController::class, 'preview'])
     ->name('monitoring.panen.preview');

Route::get('/show-draft-data/{id}', [TestController::class, 'showDraftData']);




