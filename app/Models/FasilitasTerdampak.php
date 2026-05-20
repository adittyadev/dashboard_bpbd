<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FasilitasTerdampak extends Model
{
    protected $fillable = [
        'ancaman_id',
        'kategori',
        'nama_wilayah',
        'jumlah',
        'satuan',
        'keterangan'
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }
}
