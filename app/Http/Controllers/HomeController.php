<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\DesaProfile;
use App\Models\Statistic;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $profile = DesaProfile::first();
    
    if (!$profile) {
        return redirect()->route('install'); // Or handle differently
    }

    $statistik = Statistic::latest()->first();
    $beritaTerbaru = Berita::where('is_published', true)
        ->latest('published_at')
        ->take(3)
        ->get();

    return view('home', compact('profile', 'statistik', 'beritaTerbaru'));

    }

    public function profil()
    {
        $profile = DesaProfile::first();
        return view('profil', compact('profile'));
    }

    public function statistik()
{
    $statistik = Statistic::orderBy('tahun')->get();
    $latestStat = Statistic::latest()->first();

    return view('statistik', [
        'statistik' => $statistik,
        'latestStat' => $latestStat,
        'tahun' => $statistik->pluck('tahun')->values(),
        'jumlah_penduduk' => $statistik->pluck('jumlah_penduduk')->values()
    ]);
}

    public function berita()
    {
        $berita = Berita::where('is_published', true)
            ->latest('published_at')
            ->paginate(5);

        return view('berita.index', compact('berita'));
    }

    public function showBerita(Berita $berita)
    {
        if (!$berita->is_published) {
            abort(404);
        }

        return view('berita.show', compact('berita'));
    }
}