@extends('layouts.app')

@section('title', 'Profil Desa')
@section('content')

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h1 class="mb-4">Profil Desa {{ $profile->nama_desa }}</h1>
            
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Visi dan Misi Desa</h5>
                </div>
                <div class="card-body">
                    {!! $profile->visi_misi !!}
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Sejarah Desa</h5>
                </div>
                <div class="card-body">
                    {!! $profile->sejarah !!}
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Informasi Desa</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <strong>Nama Desa:</strong> {{ $profile->nama_desa }}
                        </li>
                        <li class="list-group-item">
                            <strong>Kecamatan:</strong> {{ $profile->kecamatan }}
                        </li>
                        <li class="list-group-item">
                            <strong>Kabupaten:</strong> {{ $profile->kabupaten }}
                        </li>
                        <li class="list-group-item">
                            <strong>Provinsi:</strong> {{ $profile->provinsi }}
                        </li>
                        <li class="list-group-item">
                            <strong>Kode Pos:</strong> {{ $profile->kode_pos }}
                        </li>
                        <li class="list-group-item">
                            <strong>Alamat:</strong> {{ $profile->alamat }}
                        </li>
                        <li class="list-group-item">
                            <strong>Telepon:</strong> {{ $profile->telepon }}
                        </li>
                        <li class="list-group-item">
                            <strong>Email:</strong> {{ $profile->email }}
                        </li>
                        @if($profile->website)
                            <li class="list-group-item">
                                <strong>Website:</strong> <a href="{{ $profile->website }}" target="_blank">{{ $profile->website }}</a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
            
            @if($profile->logo)
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Logo Desa</h5>
                    </div>
                    <div class="card-body text-center">
                        <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo Desa {{ $profile->nama_desa }}" class="img-fluid" style="max-height: 200px;">
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection