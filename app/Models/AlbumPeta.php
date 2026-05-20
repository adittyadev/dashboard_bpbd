<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AlbumPeta extends Model
{
    use HasFactory;

    protected $fillable = [
        'ancaman_id',
        'judul_peta',
        'gambar',
        'deskripsi'
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }
}
