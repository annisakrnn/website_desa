<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'nik', 'jenis_kelamin', 'umur', 'agama',
        'pekerjaan', 'alamat', 'status_perkawinan', 'pendidikan_terakhir'
    ];
}