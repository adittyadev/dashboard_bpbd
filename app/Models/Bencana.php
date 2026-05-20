<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bencana extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_bencana',
        'jenis_bencana',
        'deskripsi',
        'status'
    ];

    public function ancamans()
    {
        return $this->hasMany(Ancaman::class);
    }
}
