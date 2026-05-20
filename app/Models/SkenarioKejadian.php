<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SkenarioKejadian extends Model
{
    use HasFactory;

    protected $fillable = [
        'ancaman_id',
        'waktu_kejadian',
        'lokasi',
        'pemicu',
        'jarak',
        'gelombang_pertama',
        'gelombang_lanjutan',
        'landaan_tsunami',
        'durasi',
        'peringatan_dini',
        'cakupan_wilayah',
        'video_url',

        // GUNUNG API
        'jenis_erupsi',
        'potensi_lahar',
        'arah_luncuran'
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }
}
