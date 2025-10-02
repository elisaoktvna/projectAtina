<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FinalizeRegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        // ================= STEP 1 =================
            'reg' => 'required|string|max:20|unique:registrations,reg',
            'nama_tambak' => 'required|string|max:255',
            'luas' => 'required|numeric|min:0',
            'id_kecamatan' => 'required|exists:subdistricts,id',
            'desa' => 'required|string|max:100',
            'status_kepemilikan' => 'required|string|in:Milik Pribadi,Kolektif,Perusahaan,Sewa',
            'tanggal_sewa_mulai' => 'required_if:status_kepemilikan,Sewa|nullable|date',
            'tanggal_sewa_selesai' => 'required_if:status_kepemilikan,Sewa|nullable|date|after_or_equal:tanggal_sewa_mulai',
            'status_tanah' => 'required|string|in:Sertifikat,Petok D,Lainnya',
            'status_tanah_lainnya' => 'required_if:status_tanah,Lainnya|nullable|string|max:255',
            'sejarah_lahan' => 'required|string',
            'nama_petani' => 'required|string|max:255',
            'alamat' => 'required|string',
            'hp' => 'required|string|max:20',
            'nama_pendega' => 'required|string|max:255',
            'rencana_panen' => 'required|string|max:100',
            'umur_udang' => 'required|numeric|integer|min:0',
            'rencana_jual' => 'required|string|in:Lelang,Atina,dll',
            'rencana_jual_lainnya' => 'required_if:rencana_jual,dll|nullable|string|max:255',
            'jenis' => 'nullable|array', 'jenis.*' => 'nullable|string',
            'jumlah' => 'nullable|array', 'jumlah.*' => 'nullable|numeric',
            'bulan_tahun' => 'nullable|array', 'bulan_tahun.*' => 'nullable|string',
            'tanggal' => 'required|date',
            'ttd' => 'required|string',
            'form_attachments' => 'nullable|array',

            // ================= STEP 2 =================
            'q1' => 'required|string|in:ya,tidak',
            'q2' => 'required|string|in:ya,tidak',
            'q3' => 'required|string|in:ya,tidak',
            'q4' => 'required|string|in:ya,tidak',
            'q5' => 'required|string|in:ya,tidak',
            'q6' => 'required|string|in:ya,tidak',
            'q7' => 'required|string|in:ya,tidak',
            'ttd_step_2' => 'required|string',

            // ================= STEP 3 =================
            'inspektur' => 'nullable|string|max:255',
            'jam_mulai' => 'nullable|date_format:H:i',
            'jam_selesai' => 'nullable|date_format:H:i|after_or_equal:jam_mulai',
            'ttd_inspektur' => 'required|string',
            'ttd_hadir' => 'required|string',
            'keputusan' => 'nullable|array',
            'tahun_dibuka' => 'nullable|digits:4|integer|min:1900|max:'.date('Y'),

            // ================= STEP 4 =================
            'ttd_inspektur_step4' => 'required|string',
            'ttd_pendega_step4' => 'required|string',
            'luas_efektif_ha' => 'nullable|numeric|min:0',

            // ================= STEP 5 =================
            'tables' => 'nullable|array',
            'tables.tebar_windu' => 'nullable|array', 'tables.tebar_windu.*.tanggal' => 'nullable|date',
            'tables.tebar_bandeng' => 'nullable|array', 'tables.tebar_bandeng.*.tanggal' => 'nullable|date',
            'tables.pengeringan' => 'nullable|array', 'tables.pengeringan.*.tanggal_mulai' => 'nullable|date',
            'tables.pemakaian_penunjang' => 'nullable|array', 'tables.pemakaian_penunjang.*.tanggal' => 'nullable|date',

            // ================= STEP 6 =================
            'budidaya' => 'nullable|array',
            'panen' => 'nullable|array',
            'panen.panen_windu' => 'nullable|array',
            'panen.panen_bandeng' => 'nullable|array',
            'panen.panen_lain' => 'nullable|array',

            // ================= STEP 7 =================
            'catatan_harian_status' => 'nullable|array',
            'toilet' => 'nullable|string|in:ada,tidak',
            'pembukaan' => 'nullable|string|in:tidak,ya',

            // ================= STEP 8 =================
            'gambar_tambak' => 'required|string',
            'memo' => 'nullable|string',

            // ================= STEP 9 =================
            'koordinat_lokasi' => 'required|string|max:100',
            'update_date' => 'required|date',
            'gambar_peta_tambak' => 'required|string',

        ];
    }
}
