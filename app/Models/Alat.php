<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'divisi',
        'kategori',
        'lokasi',
        'status',

        // AI fields
        'ai_tanggal_prediksi',
        'ai_interval',
        'ai_skor',
        'ai_status',
        'merek',
        'tipe',
        'serial_number',
        'tahun_pembuatan',
        'jumlah_unit',
        'kondisi_persen'
    ];
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    public function kerusakans()
    {
        return $this->hasMany(Kerusakan::class);
    }
    public function performas()
    {
        return $this->hasMany(PerformaAlat::class);
    }
    public function aiResult()
    {
        return $this->hasOne(AIResult::class);
    }
}
