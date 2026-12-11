<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = [
        'alat_id',
        'tanggal_maintenance',
        'jenis_maintenance',
        'teknisi',
        'catatan',
        'kondisi_setelah',
        'durasi',
        'biaya',
        'foto'
    ];

    // relasi ke alat
    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }

    public function kerusakan()
    {
        return $this->belongsTo(Kerusakan::class);
    }
}
