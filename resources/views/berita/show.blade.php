@extends('layouts.app')

@section('title', $berita->judul)
@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <article>
                <header class="mb-4">
                    <h1 class="fw-bolder mb-1">{{ $berita->judul }}</h1>
                    <div class="text-muted fst-italic mb-2">
                        Diposting pada {{ $berita->published_at->format('d F Y') }} oleh {{ $berita->user->name }}
                    </div>
                    @if($berita->gambar)
                        <img class="img-fluid rounded w-100 mb-3" src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" style="max-height: 400px; object-fit: cover;">
                    @endif
                </header>
                
                <section class="mb-5">
                    {!! $berita->isi !!}
                </section>
            </article>
            
            <div class="text-center mt-5">
                <a href="{{ route('berita') }}" class="btn btn-primary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Daftar Berita
                </a>
            </div>
        </div>
    </div>
</div>

@endsection