@extends('inspektur.registration.index')

@section('registration-content')

<div class="card">
  <div class="card-body">
    <h3 class="card-title text-center">
      PERNYATAAN PETANI ECOSHRIMP <br>
      <small class="text-muted">-untuk pengelola-</small>
    </h3>
    <hr>

    <form id="form-step2" method="POST" action="{{ route('registration.step2.store') }}" novalidate>
      @csrf

      {{-- Data Readonly dari Step 1 --}}
      <div class="alert alert-info">
        Data di bawah ini diambil dari Step 1. Kembali ke Step 1 jika ada yang perlu diubah.
      </div>
      <div class="row mb-3 align-items-center">
        <label class="col-sm-2 col-form-label">Nama Tambak</label>
        <div class="col-sm-10">
          <input type="text" class="form-control" name="nama_tambak" readonly>
        </div>
      </div>
      <div class="row mb-3 align-items-center">
        <label class="col-sm-2 col-form-label">Kecamatan</label>
        <div class="col-sm-4"><input type="text" class="form-control" name="nama_kecamatan" readonly></div>
        <label class="col-sm-2 col-form-label">Desa</label>
        <div class="col-sm-4"><input type="text" class="form-control" name="desa" readonly></div>
      </div>
      <div class="row mb-3 align-items-center">
        <label class="col-sm-2 col-form-label">Pemilik / Pengelola</label>
        <div class="col-sm-10"><input type="text" class="form-control" name="nama_petani" readonly></div>
      </div>
      <hr>

      <h6>
        Bahwa dalam proses budidaya udang saya sanggup akan melaksanakan fungsi hubungan sosial kemanusiaan
        dan masyarakat dan administratif yang meliputi sebagai berikut:
      </h6>
      <p>Berilah tanda [ ✓ ] untuk jawaban yang benar pada kolom jawaban.</p>

      {{-- Tabel Pernyataan --}}
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="text-center">
            <tr>
                <th rowspan="2" style="width: 5%;">No</th>
                <th rowspan="2">Penjelasan</th>
                <th colspan="2" style="width: 20%;">Kesanggupan</th>
            </tr>
            <tr>
                <th>Ya</th>
                <th>Tidak</th>
            </tr>
            </thead>
            <tbody>
            @php
                $pertanyaan = [
                    'q1' => 'Tidak menggunakan tenaga kerja di bawah umur selama berbudidaya',
                    'q2' => 'Semua tenaga kerja resmi dan upah dengan layak',
                    'q3' => 'Tidak ada diskriminasi baik suku, ras, agama, maupun strata sosial',
                    'q4' => 'Tidak ada kekerasan terhadap pekerja',
                    'q5' => 'Pekerja berhak menerima pelatihan atas pekerjaan yang aman dan layak',
                    'q6' => 'Tidak ada konflik dengan masyarakat sekitar',
                    'q7' => 'Fungsi Administratif (Pencatatan kegiatan tambak)'
                ];
            @endphp
            @foreach($pertanyaan as $name => $text)
                <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $text }}</td>
                <td class="text-center"><input class="form-check-input" type="radio" name="{{ $name }}" value="ya" required></td>
                <td class="text-center"><input class="form-check-input" type="radio" name="{{ $name }}" value="tidak" required></td>
                </tr>
            @endforeach
            </tbody>
        </table>
      </div>

      {{-- Tanda Tangan --}}
      <div class="d-flex justify-content-end mt-3">
        <div style="border:1px solid #000; padding:10px; background-color:#f9f9f9; border-radius:6px;">
          <label class="form-label fw-bold">Tanda Tangan Pengelola</label><br>
          <canvas id="signature-pad" width="300" height="150" style="border:1px solid #ccc;"></canvas><br>
          <button type="button" id="clear-signature" class="btn btn-warning btn-sm mt-2">Hapus</button>
          <input type="hidden" name="ttd_step_2">
        </div>
      </div>

      {{-- Tombol Navigasi --}}
      <div class="d-flex justify-content-between mt-4">
        <button type="button" class="btn btn-secondary" id="btnBack">
          <i class="bi bi-arrow-left"></i> Kembali ke Step 1
        </button>
        <div>
            <button type="reset" class="btn btn-danger me-2">Reset</button>
             <button type="button" class="btn btn-success me-2" id="btnCetak">
                  <i class="bi bi-printer"></i> Cetak PDF
             </button>
            <button type="button" class="btn btn-primary" id="btnNext">
            Lanjut ke Step 3 <i class="bi bi-arrow-right"></i>
            </button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script src="{{ asset('js/idb.js') }}"></script>

<script>
document.addEventListener("DOMContentLoaded", async function () {
    const form = document.getElementById('form-step2');
    const storeName = "step2";

    // 1. Ambil 'reg' dari URL. Ini adalah langkah paling penting.
    const urlParams = new URLSearchParams(window.location.search);
    const currentReg = urlParams.get('reg');

    if (!currentReg) {
        Swal.fire({
            title: 'Error!',
            text: 'Nomor Pendaftaran (REG) tidak ditemukan. Anda akan diarahkan kembali ke Step 1.',
            icon: 'error',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = `{{ route('registration.step1.create') }}`;
        });
        return;
    }

    // Fungsi untuk mendapatkan 'reg' saat ini (selalu sama di halaman ini)
    const getCurrentReg = () => currentReg;

    const signaturePads = {
        ttd_step_2: { // Nama key harus sama dengan 'name' di hidden input
            pad: new SignaturePad(document.getElementById("signature-pad")),
            clearBtn: document.getElementById("clear-signature"),
        }
    };

    //untuk menghubungkan tombol cetak
    document.getElementById("btnCetak").addEventListener("click", () => {
    const urlParams = new URLSearchParams(window.location.search);
    const currentReg = urlParams.get('reg');

    // arahkan ke route preview, bawa parameter reg
    window.open(`{{ route('registration.step2.preview') }}?reg=${encodeURIComponent(currentReg)}`, '_blank');
});


    // 2. Inisialisasi IndexedDB
    await idb.initDraft();

    // 3. Muat semua data yang relevan dalam satu panggilan
    // Memuat data dari 'step1' untuk field readonly, dan 'step2' untuk isian halaman ini
    await idb.restoreDraftToForm(form, currentReg, ['step1', 'step2'], signaturePads);

    // 4. Atur auto-save untuk semua isian di form ini
    idb.setupAutoSave(form, getCurrentReg, storeName);

    // 5. Atur auto-save untuk signature pad
    idb.setupSignaturePad(
        signaturePads.ttd_step_2.pad,
        signaturePads.ttd_step_2.clearBtn,
        getCurrentReg,
        'ttd_step_2', // 'name' dari hidden input
        storeName
    );

    // 6. Logika Tombol Navigasi
    document.getElementById("btnBack").addEventListener("click", () => {
        // Kembali ke Step 1 dengan membawa 'reg'
        window.location.href = `{{ route('registration.step1.create') }}?reg=${encodeURIComponent(currentReg)}`;
    });

    document.getElementById("btnNext").addEventListener("click", async () => {
        // Validasi form sebelum lanjut
        if (!form.checkValidity() || signaturePads.ttd_step_2.pad.isEmpty()) {
            form.reportValidity(); // Tampilkan pesan error HTML5 bawaan
            Swal.fire('Perhatian', 'Harap isi semua pernyataan dan berikan tanda tangan sebelum melanjutkan.', 'warning');
            return;
        }

        // --- MODIFIKASI DIMULAI DI SINI ---

        // Tambahkan konfirmasi SweetAlert (agar konsisten dengan Step 1)
        const confirm = await Swal.fire({
            title: "Lanjut ke Step 3?",
            text: "Data untuk Step 2 akan disimpan dalam draf.",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Ya, Lanjut",
            cancelButtonText: "Batal",
        });

        if (confirm.isConfirmed) {

            // --- 👇 PENERAPAN DI SINI 👇 ---
            // Tambahkan penanda bahwa step 2 sudah selesai ke IndexedDB
            // 'storeName' Anda adalah "step2"
            // 'currentReg' sudah didefinisikan di atas
            await idb.saveDraft(currentReg, 'step2_completed', true, storeName);
            // --- 👆 BATAS PENERAPAN 👆 ---

            // Lanjut ke Step 3 dengan membawa 'reg'
            window.location.href = `{{ route('registration.step3.create') }}?reg=${encodeURIComponent(currentReg)}`;
        }

        // Lanjut ke Step 3 dengan membawa 'reg'
        // window.location.href = `{{ route('registration.step3.create') }}?reg=${encodeURIComponent(currentReg)}`;
    });
});
</script>
@endsection
