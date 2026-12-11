<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformaAlat extends Model
{
    protected $table = 'performa_alat';

    protected $fillable = [
        'alat_id',
        'tanggal',
        'operasi_terputus',
        'serviceability',
        'jam_operasional',
        'jumlah_unit',
        'hari_dalam_bulan',
        'jam_operasional_bulanan',
        'keterangan'
    ];

    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }
}