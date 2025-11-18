<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;
    protected $fillable = [
        'reg',
        'inspector_id',
        'status',
        'draft_data',
        'inspection_date',
        'approved_by',
        'approved_at',
        'ttd_approver',
        'rejection_reason',
        'pdf_path',
    ];

    /**
     * Memberitahu Laravel untuk mengubah tipe data secara otomatis.
     */
    protected $casts = [
        'draft_data' => 'array', // <-- Sangat penting!
        'inspection_date' => 'date',
        'approved_at' => 'datetime',
    ];

    protected $appends = ['nama_tambak']; // ← ini penting

    public function getNamaTambakAttribute()
    {
        // 1. Cek dulu jika draft_data kosong
        if (empty($this->draft_data)) {
            return 'Tidak Ada Nama';
        }

        // 2. Tentukan apakah draft_data sudah array atau masih string JSON
        $data = is_array($this->draft_data)
            ? $this->draft_data
            : json_decode($this->draft_data, true);

        // 3. Jika setelah di-decode ternyata bukan array (JSON tidak valid), kembalikan pesan
        if (!is_array($data)) {
            return 'Data Corrupt';
        }

        // 4. Baru cari kuncinya dengan aman
        return $data['nama_tambak'] ?? 'Tidak Ada Nama';
    }

    /**
     * RELASI: Pendaftaran ini dimiliki oleh satu User (Inspektur).
     */
    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspector_id', 'id');
    }



    /**
     * RELASI: Pendaftaran ini disetujui oleh satu User (Approver).
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * RELASI: Pendaftaran ini akan menghasilkan satu Pond (setelah disetujui).
     */
    public function pond()
    {
        return $this->hasOne(Pond::class);
    }

    public function ponds()
    {
        return $this->hasOne(Pond::class, 'registration_id');
    }
}
