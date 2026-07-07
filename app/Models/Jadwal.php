<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = [
        'kelas_id',
        'hari',
        'jam',
        'ruangan',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}