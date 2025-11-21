<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HarvestMonitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'pond_id',
        'statement_answers',
        'farmer_name_signature',
        'farmer_signature_path',
        'inspector_name_signature',
        'inspector_signature_path',
        'manager_name_signature',
        'manager_signature_path',
        'statement_pdf_path',
        'status',
        'approved_by_user_id',
        'approved_at',
        'statement_pdf_path',
        'monitoring_pdf_path',
        'harvest_date',
        'species',
        'total_kg',
        'size_ll',
        'size_l',
        'size_m',
        'size_s',
        'size_ss',
        'size_c',
        'size_reject',
        'sell_to_other',
        'findings_of_non_conformity',
        'monitoring_data', // <--- [BARU] Tambahkan ini
        'batch_harvest_data',
        'inputted_by_user_id',
    ];

    /**
     * Casting tipe data otomatis.
     * 'statement_answers' => 'array' akan otomatis mengubah JSON ke Array PHP.
     */
    protected $casts = [
        'statement_answers' => 'array',
        'monitoring_data' => 'array',
        'batch_harvest_data' => 'array',
        'approved_at' => 'datetime',
        'harvest_date' => 'date',
    ];

    // --- RELASI ---

    /**
     * Relasi ke Tambak (Pond).
     */
    public function pond()
    {
        return $this->belongsTo(Pond::class);
    }

    /**
     * Relasi ke User yang melakukan approval (Manajer).
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    /**
     * Relasi ke User yang menginput hasil panen akhir.
     */
    public function inputter()
    {
        return $this->belongsTo(User::class, 'inputted_by_user_id');
    }
}
