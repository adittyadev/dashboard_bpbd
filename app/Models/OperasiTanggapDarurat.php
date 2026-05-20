<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OperasiTanggapDarurat extends Model
{
    use HasFactory;

    protected $fillable = [
        'ancaman_id',
        'nama_fase',
        'tindakan'
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }
}
