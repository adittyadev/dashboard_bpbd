<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JaringanKomunikasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'ancaman_id',
        'nama_instansi',
        'jenis_komunikasi',
        'frekuensi',
        'kontak',
        'keterangan'
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }
}
