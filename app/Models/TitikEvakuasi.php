<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TitikEvakuasi extends Model
{
    protected $fillable = [
        'ancaman_id',
        'nama_tempat',
        'kapasitas',
        'latitude',
        'longitude',
        'alamat',
        'status'
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }
}
