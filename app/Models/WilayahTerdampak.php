<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WilayahTerdampak extends Model
{
    use HasFactory;

    protected $fillable = [
        'ancaman_id',
        'nama_wilayah',
        'jumlah_penduduk',
        'mengungsi',
        'meninggal',
        'hilang',
        'luka_berat',
        'luka_sedang',
        'luka_ringan',
        'wna_terdampak'
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }
}
