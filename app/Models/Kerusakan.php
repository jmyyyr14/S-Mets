<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kerusakan extends Model
{
    protected $fillable = [
        'alat_id',
        'tanggal_kerusakan',
        'pelapor',
        'gejala',
        'tingkat',
        'status',
        'downtime_jam',
        'estimasi_biaya',
        'foto',
        'catatan'
    ];

    /* ================= RELASI ================= */

    // Kerusakan milik 1 alat
    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }

    // Kerusakan bisa punya 1 maintenance (opsional)
    public function maintenance()
    {
        return $this->hasOne(Maintenance::class);
    }
}
