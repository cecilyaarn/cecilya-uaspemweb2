<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelatih extends Model
{
    protected $table = 'pelatih';

    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'no_hp',
        'alamat',
    ];
}