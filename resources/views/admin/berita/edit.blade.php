@extends('admin.layout')

@section('title', 'Edit Berita')
@section('content')

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Berita</h1>
        <a href="{{ route('admin.berita') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Berita</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="judul">Judul Berita</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $berita->judul) }}" required>
                </div>
                
                <div class="form-group">
                    <label for="isi">Isi Berita</label>
                    <textarea class="form-control" id="isi" name="isi" rows="10" required>{{ old('isi', $berita->isi) }}</textarea>
                </div>
                
                <div class="form-group">
                    <label for="gambar">Gambar Berita</label>
                    <input type="file" class="form-control-file" id="gambar" name="gambar">
                    <small class="form-text text-muted">Ukuran maksimal 2MB, format: jpeg, png, jpg, gif</small>
                    @if($berita->gambar)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="Gambar Berita" width="200" class="img-thumbnail">
                            <div class="form-check mt-2">
                                <input type="checkbox" class="form-check-input" id="hapus_gambar" name="hapus_gambar">
                                <label class="form-check-label" for="hapus_gambar">Hapus gambar</label>
                            </div>
                        </div>
                    @endif
                </div>
                
                <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="is_published" name="is_published" {{ old('is_published', $berita->is_published) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_published">Publikasikan sekarang</label>
                </div>
                
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('isi', {
        toolbar: [
            { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat'] },
            { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Blockquote'] },
            { name: 'links', items: ['Link', 'Unlink'] },
            { name: 'insert', items: ['Image', 'Table'] },
            { name: 'tools', items: ['Maximize'] },
            { name: 'document', items: ['Source'] }
        ],
        height: 300
    });
</script>
@endpush

@endsection