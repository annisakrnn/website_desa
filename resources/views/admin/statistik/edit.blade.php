@extends('admin.layout')

@section('title', 'Edit Statistik Desa')
@section('content')

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Data Statistik</h1>
        <a href="{{ route('admin.statistik') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Data Statistik</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.statistik.update', $statistik->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="tahun">Tahun</label>
                    <input type="number" class="form-control" id="tahun" name="tahun" min="2000" max="{{ date('Y') + 1 }}" value="{{ old('tahun', $statistik->tahun) }}" required>
                    @error('tahun')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="jumlah_penduduk">Jumlah Penduduk</label>
                    <input type="number" class="form-control" id="jumlah_penduduk" name="jumlah_penduduk" min="1" value="{{ old('jumlah_penduduk', $statistik->jumlah_penduduk) }}" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="jumlah_laki_laki">Jumlah Laki-laki</label>
                            <input type="number" class="form-control" id="jumlah_laki_laki" name="jumlah_laki_laki" min="0" value="{{ old('jumlah_laki_laki', $statistik->jumlah_laki_laki) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="jumlah_perempuan">Jumlah Perempuan</label>
                            <input type="number" class="form-control" id="jumlah_perempuan" name="jumlah_perempuan" min="0" value="{{ old('jumlah_perempuan', $statistik->jumlah_perempuan) }}" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="jumlah_kk">Jumlah Kepala Keluarga (KK)</label>
                    <input type="number" class="form-control" id="jumlah_kk" name="jumlah_kk" min="1" value="{{ old('jumlah_kk', $statistik->jumlah_kk) }}" required>
                </div>
                
                <div class="form-group">
                    <label for="luas_wilayah">Luas Wilayah (Hektar)</label>
                    <input type="number" class="form-control" id="luas_wilayah" name="luas_wilayah" min="1" value="{{ old('luas_wilayah', $statistik->luas_wilayah) }}" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="jumlah_rt">Jumlah RT</label>
                            <input type="number" class="form-control" id="jumlah_rt" name="jumlah_rt" min="1" value="{{ old('jumlah_rt', $statistik->jumlah_rt) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="jumlah_rw">Jumlah RW</label>
                            <input type="number" class="form-control" id="jumlah_rw" name="jumlah_rw" min="1" value="{{ old('jumlah_rw', $statistik->jumlah_rw) }}" required>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>

@endsection