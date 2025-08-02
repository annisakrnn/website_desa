<?php

namespace Database\Seeders;

use App\Models\Penduduk;
use Illuminate\Database\Seeder;

class PendudukSeeder extends Seeder
{
    public function run()
    {
        $agama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha'];
        $pekerjaan = ['Petani', 'Wiraswasta', 'PNS', 'Guru', 'Buruh'];
        
        for ($i = 0; $i < 100; $i++) {
            Penduduk::create([
                'nama' => 'Penduduk ' . ($i + 1),
                'nik' => '1234567890' . $i,
                'jenis_kelamin' => rand(0, 1) ? 'L' : 'P',
                'umur' => rand(1, 80),
                'agama' => $agama[array_rand($agama)],
                'pekerjaan' => $pekerjaan[array_rand($pekerjaan)],
                'alamat' => 'Jl. Desa No.' . ($i + 1),
                'status_perkawinan' => ['Belum Kawin', 'Kawin', 'Cerai'][rand(0, 2)],
                'pendidikan_terakhir' => ['SD', 'SMP', 'SMA', 'D3', 'S1'][rand(0, 4)]
            ]);
        }
    }
}