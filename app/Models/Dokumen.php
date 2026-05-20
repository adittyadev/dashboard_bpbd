<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $fillable = [
        'ancaman_id',
        'judul',
        'file_dokumen',
        'jenis_dokumen'
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }
}
