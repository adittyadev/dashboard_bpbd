<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Logistik extends Model
{
    use HasFactory;

    protected $fillable = [
        'ancaman_id',
        'nama_logistik',
        'jumlah',
        'satuan',
        'status_ketersediaan',
        'persentase'
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }
}
