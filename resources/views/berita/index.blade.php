@extends('layouts.app')

@section('title', 'Berita Desa')
@section('content')

<div class="container py-5">
    <h1 class="mb-4">Berita Desa</h1>
    
    <div class="row">
        @forelse($berita as $item)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    @if($item->gambar)
                        <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top berita-img" alt="{{ $item->judul }}">
                    @else
                        <img src="{{ asset('images/default-news.jpg') }}" class="card-img-top berita-img" alt="Default Image">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $item->judul }}</h5>
                        <p class="card-text">{{ $item->excerpt }}</p>
                        <p class="text-muted small">Dipublikasikan: {{ $item->published_at->format('d M Y H:i') }}</p>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="{{ route('berita.show', $item->slug) }}" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Belum ada berita tersedia</div>
            </div>
        @endforelse
    </div>
    
    <div class="d-flex justify-content-center mt-4">
        {{ $berita->links() }}
    </div>
</div>

@endsection