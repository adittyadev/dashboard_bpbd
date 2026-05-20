<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PetaRawan extends Model
{
    use HasFactory;

    protected $fillable = [
        'ancaman_id',
        'nama_lokasi',
        'latitude',
        'longitude',
        'level_risiko',
        'warna_marker'
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }
}
