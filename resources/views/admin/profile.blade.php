@extends('admin.layout')

@section('title', 'Profil Desa')
@section('content')

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Profil Desa</h1>
    </div>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Edit Profil Desa</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nama_desa">Nama Desa</label>
                            <input type="text" class="form-control" id="nama_desa" name="nama_desa" value="{{ old('nama_desa', $profile->nama_desa ?? '') }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="kecamatan">Kecamatan</label>
                            <input type="text" class="form-control" id="kecamatan" name="kecamatan" value="{{ old('kecamatan', $profile->kecamatan ?? '') }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="kabupaten">Kabupaten</label>
                            <input type="text" class="form-control" id="kabupaten" name="kabupaten" value="{{ old('kabupaten', $profile->kabupaten ?? '') }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="provinsi">Provinsi</label>
                            <input type="text" class="form-control" id="provinsi" name="provinsi" value="{{ old('provinsi', $profile->provinsi ?? '') }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="kode_pos">Kode Pos</label>
                            <input type="text" class="form-control" id="kode_pos" name="kode_pos" value="{{ old('kode_pos', $profile->kode_pos ?? '') }}" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="2" required>{{ old('alamat', $profile->alamat ?? '') }}</textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="telepon">Telepon</label>
                            <input type="text" class="form-control" id="telepon" name="telepon" value="{{ old('telepon', $profile->telepon ?? '') }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $profile->email ?? '') }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="website">Website</label>
                            <input type="url" class="form-control" id="website" name="website" value="{{ old('website', $profile->website ?? '') }}">
                        </div>
                        
                        <div class="form-group">
                            <label for="logo">Logo Desa</label>
                            <input type="file" class="form-control-file" id="logo" name="logo">
                            @if($profile->logo ?? false)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo Desa" width="100">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="visi_misi">Visi dan Misi</label>
                    <textarea class="form-control" id="visi_misi" name="visi_misi" rows="5" required>{{ old('visi_misi', $profile->visi_misi ?? '') }}</textarea>
                </div>
                
                <div class="form-group">
                    <label for="sejarah">Sejarah Desa</label>
                    <textarea class="form-control" id="sejarah" name="sejarah" rows="5" required>{{ old('sejarah', $profile->sejarah ?? '') }}</textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>

@endsection