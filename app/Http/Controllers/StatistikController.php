<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\Apbdes;
use App\Models\Fasilitas;

class StatistikController extends Controller
{
    public function index()
    {
        // Data Kependudukan
        $totalPenduduk = Penduduk::count();
        $pendudukLaki = Penduduk::where('jenis_kelamin', 'L')->count();
        $pendudukPerempuan = Penduduk::where('jenis_kelamin', 'P')->count();
        
        // Kelompok Umur
        $umurGroups = [
            '0-5' => Penduduk::whereBetween('umur', [0, 5])->count(),
            '6-12' => Penduduk::whereBetween('umur', [6, 12])->count(),
            '13-19' => Penduduk::whereBetween('umur', [13, 19])->count(),
            '20-35' => Penduduk::whereBetween('umur', [20, 35])->count(),
            '36-55' => Penduduk::whereBetween('umur', [36, 55])->count(),
            '56+' => Penduduk::where('umur', '>', 55)->count()
        ];
        
        // Data Agama
        $agamaGroups = Penduduk::selectRaw('agama, count(*) as total')
            ->groupBy('agama')
            ->pluck('total', 'agama')
            ->toArray();
            
        // APBDes
        $apbdes = Apbdes::orderBy('tahun', 'desc')->get();
        
        // Fasilitas
        $fasilitas = Fasilitas::all();
        
        return view('statistik.index', compact(
            'totalPenduduk',
            'pendudukLaki',
            'pendudukPerempuan',
            'umurGroups',
            'agamaGroups',
            'apbdes',
            'fasilitas'
        ));
    }
}