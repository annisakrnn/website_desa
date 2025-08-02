<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Statistic extends Model
{
    use HasFactory;

    protected $fillable = [
        'jumlah_penduduk',
        'jumlah_kk',
        'jumlah_laki_laki',
        'jumlah_perempuan',
        'luas_wilayah',
        'jumlah_rt',
        'jumlah_rw',
        'tahun',
    ];

    public function getPersentaseLakiLakiAttribute()
    {
        return ($this->jumlah_laki_laki / $this->jumlah_penduduk) * 100;
    }

    public function getPersentasePerempuanAttribute()
    {
        return ($this->jumlah_perempuan / $this->jumlah_penduduk) * 100;
    }
}