<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoskoKomando extends Model
{
    protected $fillable = [
        'ancaman_id',
        'nama_posko',
        'jenis_posko',
        'latitude',
        'longitude',
        'alamat'
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }
}
