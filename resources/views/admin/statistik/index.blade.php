@extends('admin.layout')

@section('title', 'Statistik Desa')
@section('content')

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Statistik Desa</h1>
        <a href="{{ route('admin.statistik.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Data
        </a>
    </div>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Statistik Desa</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Tahun</th>
                            <th>Jumlah Penduduk</th>
                            <th>Laki-laki</th>
                            <th>Perempuan</th>
                            <th>Jumlah KK</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($statistik as $stat)
                            <tr>
                                <td>{{ $stat->tahun }}</td>
                                <td>{{ number_format($stat->jumlah_penduduk) }}</td>
                                <td>{{ number_format($stat->jumlah_laki_laki) }}</td>
                                <td>{{ number_format($stat->jumlah_perempuan) }}</td>
                                <td>{{ number_format($stat->jumlah_kk) }}</td>
                                <td>
                                    <a href="{{ route('admin.statistik.edit', $stat->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.statistik.destroy', $stat->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection