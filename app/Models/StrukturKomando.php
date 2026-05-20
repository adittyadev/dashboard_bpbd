<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StrukturKomando extends Model
{
    use HasFactory;

    protected $fillable = [
        'ancaman_id',
        'nama_bidang',
        'pimpinan',
        'tugas'
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }
}
