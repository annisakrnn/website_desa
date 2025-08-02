@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center mb-4">Statistik Desa</h1>
    
    <!-- Card Statistik Utama -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">Total Penduduk</h5>
                    <h2 class="card-text">{{ number_format($totalPenduduk) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">Laki-laki</h5>
                    <h2 class="card-text">{{ number_format($pendudukLaki) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">Perempuan</h5>
                    <h2 class="card-text">{{ number_format($pendudukPerempuan) }}</h2>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Grafik -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Distribusi Jenis Kelamin</h5>
                </div>
                <div class="card-body">
                    <canvas id="genderChart" height="200"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Distribusi Agama</h5>
                </div>
                <div class="card-body">
                    <canvas id="religionChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tabel APBDes -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>APBDes</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tahun</th>
                                    <th>Kategori</th>
                                    <th>Jumlah (Rp)</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($apbdes as $item)
                                <tr>
                                    <td>{{ $item->tahun }}</td>
                                    <td>{{ $item->kategori }}</td>
                                    <td>{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                    <td>{{ $item->keterangan }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Grafik Jenis Kelamin
    const genderCtx = document.getElementById('genderChart').getContext('2d');
    new Chart(genderCtx, {
        type: 'pie',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                data: [{{ $pendudukLaki }}, {{ $pendudukPerempuan }}],
                backgroundColor: ['#36a2eb', '#ff6384'],
            }]
        }
    });
    
    // Grafik Agama
    const religionCtx = document.getElementById('religionChart').getContext('2d');
    new Chart(religionCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($agamaGroups)) !!},
            datasets: [{
                data: {!! json_encode(array_values($agamaGroups)) !!},
                backgroundColor: [
                    '#ff6384', '#36a2eb', '#ffce56', '#4bc0c0', '#9966ff'
                ],
            }]
        }
    });
</script>
@endsection
@endsection