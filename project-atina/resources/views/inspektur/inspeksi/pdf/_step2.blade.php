@php
    // Helper untuk checkbox
    $check = fn($val) => !empty($val) ? '✔' : ' ';
    $radio = fn($val, $expected) => (isset($val) && $val == $expected) ? '✔' : ' ';
    // Helper untuk checkbox Dejavu Sans (kotak dicentang/kosong)
    $box = fn($arr, $expected) => (is_array($arr) && in_array($expected, $arr)) ? '☑' : '☐';

    // PASTIKAN $getData DITERIMA DARI PARENT VIEW
    if (!isset($getData)) {
        // Fallback jika lupa di-pass dari report.blade.php (walaupun seharusnya di-pass)
        $getData = fn($key) => $form[$key] ?? null;
    }
@endphp
<div class="content">

    <h5>5. Detail Panen, Bahan Penunjang & Budidaya</h5>

    <div style="margin-left:10px; margin-top:5px; font-size:12px;">➤ <strong>Windu</strong></div>
    <table>
        <thead>
            <tr>
                <th style="width: 25%;">Periode</th>
                <th style="width: 15%;">Total Panen (kg)</th>
                <th style="width: 15%;">Petak Panen</th>
                <th style="width: 15%;">Pembeli</th>
                <th style="width: 30%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php $panenWindu = array_filter($form['panen_windu'] ?? [], 'array_filter'); @endphp
            @forelse($panenWindu as $row)
                @php $keteranganArr = $row['keterangan'] ?? []; @endphp
                <tr>
                    <td class="text-center">{{ $row['mulai'] ?? '-' }} s/d {{ $row['selesai'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['total_panen'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['petak'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['pembeli'] ?? '-' }}</td>
                    <td class="small-text">
                        {{ $box($keteranganArr, 'Sudah') }} Sudah &nbsp;
                        {{ $box($keteranganArr, 'Rencana') }} Rencana &nbsp;
                        {{ $box($keteranganArr, 'Baik') }} Baik <br>
                        {{ $box($keteranganArr, 'Cukup') }} Cukup &nbsp;
                        {{ $box($keteranganArr, 'Kurang') }} Kurang &nbsp;
                        {{ $box($keteranganArr, 'Gagal') }} Gagal <br>
                        {{ $box($keteranganArr, 'Total') }} Total &nbsp;
                        {{ $box($keteranganArr, 'Culik') }} Culik &nbsp;
                        {{ $box($keteranganArr, 'Sisa') }} Sisa

                        <div style="margin-top:2px;">
                            <strong>Ket. Tambahan:</strong>
                            {{ $row['keterangan_text'] ?? '' }}
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Tidak ada data panen windu.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-left:10px; margin-top:5px; font-size:12px;">➤ <strong>Spesies Lainnya</strong></div>
    <table>
        <thead>
            <tr>
                <th>Periode</th>
                <th>Total Panen (kg)</th>
                <th>Spesies</th>
                <th>Petak Panen</th>
                <th>Pembeli</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php $panenLain = array_filter($form['spesies_lainnya'] ?? [], 'array_filter'); @endphp
            @forelse($panenLain as $row)
                <tr>
                    <td class="text-center">{{ $row['tanggal'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['total_panen'] ?? '' }}</td>
                    <td class="text-center">{{ $row['spesies'] ?? '' }}</td>
                    <td class="text-center">{{ $row['petak_panen'] ?? '' }}</td>
                    <td class="text-center">{{ $row['pembeli'] ?? '' }}</td>
                    <td class="text-center">{{ $row['keterangan'] ?? '' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada data panen spesies lain.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table>
        <tr>
            <td style="width:50%;">
                Catatan Panen: [{{ $radio($form['catatan_panen'] ?? '', 'Tersedia') }}] Tersedia [{{ $radio($form['catatan_panen'] ?? '', 'Tidak Tersedia') }}] Tidak Tersedia
            </td>
            <td style="width:50%;">
                Bukti transaksi: [{{ $radio($form['transaksi'] ?? '', 'Ya') }}] Ya [{{ $radio($form['transaksi'] ?? '', 'Tidak') }}] Tidak
                <br>Ket: {{ $form['transaksi_text'] ?? '-' }}
            </td>
        </tr>
    </table>
    <p style="font-style:italic; font-size:10px; margin-top:0px;">
        (Inspektur melampirkan bukti foto pencatatan panen dan bukti transaksi penjualan)
    </p>
{{-- 
    <div class="page-break"></div> --}}

    {{-- Halaman baru untuk Bahan Penunjang dan Budidaya --}}
    <strong>● Pemakaian Bahan Penunjang</strong>
    <table>
        <thead>
            <tr>
                <th>Periode</th>
                <th>Jenis/Nama</th>
                <th>Petak</th>
                <th>Kuantitas (Kg)</th>
                <th>Asal Beli</th>
                <th>Ket</th>
            </tr>
        </thead>
        <tbody>
            @php $bahan = array_filter($form['bahan_penunjang'] ?? [], 'array_filter'); @endphp
            @forelse($bahan as $row)
                <tr>
                    <td class="text-center">{{ $row['mulai'] ?? '-' }} s/d {{ $row['selesai'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['jenis_produk'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['petak_pengguna'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['kuantitas'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['asal_beli'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['keterangan'] ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada data bahan penunjang.</td></tr>
            @endforelse
        </tbody>
    </table>
    <table>
        <tr>
            <td style="width:50%;">
                Catatan penggunaan: [{{ $radio($form['catatan_penggunaan'] ?? '', 'Tersedia') }}] Tersedia [{{ $radio($form['catatan_penggunaan'] ?? '', 'Tidak Tersedia') }}] Tidak Tersedia
            </td>
            <td style="width:50%;">
                Bukti pembelian: [{{ $radio($form['bukti'] ?? '', 'Ya') }}] Ya [{{ $radio($form['bukti'] ?? '', 'Tidak') }}] Tidak
                <br>Ket: {{ $form['bukti_text'] ?? '-' }}
            </td>
        </tr>
    </table>
    <p style="font-style:italic; font-size:10px; margin-top:0px;">
        (Inspektur melampirkan bukti foto pencatatan bahan penunjang dan bukti transaksi pembelian bahan penunjang)
    </p>

    <strong>● Budidaya</strong>
    <table>
        <tr>
            <td>Peralatan: {{ $form['peralatan_digunakan'] ?? '-' }}</td>
            <td>Manajemen air: {{ $form['manajemen_air'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Pengelolaan air buangan: {{ $form['pengelolaan_air_buangan'] ?? '-' }}</td>
            <td>Manajemen pakan: {{ $form['manajemen_pakan'] ?? '-' }}</td>
        </tr>
    </table>

    <h5>6. Predator Kontrol</h5>
    <table>
        <tr>
            <td style="width:50%;">
                Dikendalikan dengan tindakan mematikan:
                [{{ $radio($form['predator_mematikan'] ?? '', 'Ya') }}] Ya [{{ $radio($form['predator_mematikan'] ?? '', 'Tidak') }}] Tidak
                <br>Ket: {{ $form['predator_mematikan_ket'] ?? '-' }}
            </td>
            <td style="width:50%;">
                Ditemukan mati tidak sengaja:
                [{{ $radio($form['predator_mati'] ?? '', 'Ya') }}] Ya [{{ $radio($form['predator_mati'] ?? '', 'Tidak') }}] Tidak
                <br>Ket: {{ $form['predator_mati_ket'] ?? '-' }}
            </td>
        </tr>
        <tr>
            <td colspan="2">
                Cara pencegahan predator masuk: {{ $form['bahan_atau_alat'] ?? '-' }}
            </td>
        </tr>
    </table>

    <h5>7. Lingkungan, Kebersihan & Manajemen Penyakit</h5>
    <table>
        <tr>
            <td style="width:50%;">
                Lahan budidaya dibangun tahun: {{ $form['tahun_budidaya'] ?? '-' }}
            </td>
            <td style="width:50%;">
                Perluasan setelah 1980:
                [{{ $radio($form['perluasan'] ?? '', 'Ya') }}] Ya [{{ $radio($form['perluasan'] ?? '', 'Tidak') }}] Tidak
                <br>Ket: {{ $form['perluasan_keterangan'] ?? '-' }}
            </td>
        </tr>
        <tr><td colspan="2">Lokasi tambak pada hutan lindung/konservasi: {{ $form['lokasi_hutan'] ?? '-' }}</td></tr>
        <tr><td colspan="2">Pengelolaan sampah: {{ $form['pengelolaan_sampah'] ?? '-' }}</td></tr>
        <tr><td colspan="2">Lokasi tambak: {{ $form['lokasi_tambak'] ?? '-' }}</td></tr>
        <tr><td colspan="2">Potensi kontaminasi: {{ $form['kontaminasi'] ?? '-' }}</td></tr>
        <tr><td colspan="2">Pengelolaan buangan: {{ $form['pengelolaan_buangan'] ?? '-' }}</td></tr>
        <tr><td colspan="2">Pengelolaan kesehatan udang, penyakit, kematian: {{ $form['kesehatan_udang'] ?? '-' }}</td></tr>
    </table>
</div>
