<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DesaProfile extends Model
{
    use HasFactory;

    protected $table = 'desa_profiles'; // Add this line

    protected $fillable = [
        'nama_desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'alamat',
        'telepon',
        'email',
        'website',
        'visi_misi',
        'sejarah',
        'logo',
    ];
}