@extends('layouts.app')

@section('title', 'Beranda')
@section('content')

<div class="hero-section text-center">
    <div class="container">
        @isset($profile)
            <h1 class="display-4 fw-bold">Selamat Datang di {{ $profile->nama_desa }}</h1>
            <p class="lead">Kecamatan {{ $profile->kecamatan }}, Kabupaten {{ $profile->kabupaten }}</p>
        @else
            <h1 class="display-4 fw-bold">Selamat Datang di Website Desa</h1>
            <p class="lead">Website dalam tahap pengembangan</p>
        @endisset
    </div>
</div>

<div class="container">
    <div class="row mb-5">
        <div class="col-md-8">
            <h2 class="mb-4">Profil Singkat Desa</h2>
            <p>{{ Str::limit(strip_tags($profile->sejarah), 500) }}</p>
            <a href="{{ route('profil') }}" class="btn btn-primary">Selengkapnya</a>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Statistik Desa</h5>
                </div>
                <div class="card-body">
                    @if($statistik)
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Jumlah Penduduk
                                <span class="badge bg-primary rounded-pill">{{ number_format($statistik->jumlah_penduduk) }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Jumlah KK
                                <span class="badge bg-primary rounded-pill">{{ number_format($statistik->jumlah_kk) }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Luas Wilayah
                                <span class="badge bg-primary rounded-pill">{{ number_format($statistik->luas_wilayah) }} Ha</span>
                            </li>
                        </ul>
                        <a href="{{ route('statistik') }}" class="btn btn-outline-primary mt-3 w-100">Lihat Detail Statistik</a>
                    @else
                        <p class="text-muted">Data statistik belum tersedia</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <h2 class="mb-4">Berita Terbaru</h2>
    <div class="row">
        @forelse($beritaTerbaru as $berita)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    @if($berita->gambar)
                        <img src="{{ asset('storage/' . $berita->gambar) }}" class="card-img-top berita-img" alt="{{ $berita->judul }}">
                    @else
                        <img src="{{ asset('images/default-news.jpg') }}" class="card-img-top berita-img" alt="Default Image">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $berita->judul }}</h5>
                        <p class="card-text">{{ $berita->excerpt }}</p>
                        <p class="text-muted small">Dipublikasikan: {{ $berita->published_at->format('d M Y') }}</p>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="{{ route('berita.show', $berita->slug) }}" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Belum ada berita tersedia</div>
            </div>
        @endforelse
    </div>
    <div class="text-center mt-3">
        <a href="{{ route('berita') }}" class="btn btn-outline-primary">Lihat Semua Berita</a>
    </div>
</div>

@endsection