@extends('layouts.app')

@section('title', 'Statistik Desa')
@section('content')

<!-- Add this header section right after content section -->
<div class="desa-header" style="background-color: #f8f9fa; padding: 20px 0; text-align: center; border-bottom: 2px solid #dee2e6;">
    <div style="font-size: 24px; font-weight: bold;">Desa Makmur</div>
    <div style="font-size: 18px; color: #6c757d;">Statistik</div>
</div>

<div class="container py-5">
    <h1 class="mb-4">Statistik Desa {{ $desaProfile->nama_desa ?? '' }}</h1>
    
    @if($latestStat)
        <div class="row mb-5">
            <div class="col-md-4 mb-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Jumlah Penduduk</h5>
                        <h2 class="text-primary">{{ number_format($latestStat->jumlah_penduduk) }}</h2>
                        <p class="text-muted">Tahun {{ $latestStat->tahun }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Jumlah Keluarga</h5>
                        <h2 class="text-primary">{{ number_format($latestStat->jumlah_kk) }}</h2>
                        <p class="text-muted">Tahun {{ $latestStat->tahun }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Luas Wilayah</h5>
                        <h2 class="text-primary">{{ number_format($latestStat->luas_wilayah) }} Ha</h2>
                        <p class="text-muted">Tahun {{ $latestStat->tahun }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Komposisi Penduduk</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="genderChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Perkembangan Penduduk</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="height: 400px;">
                            <canvas id="populationChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Data Statistik Lengkap</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Tahun</th>
                                <th>Jumlah Penduduk</th>
                                <th>Laki-laki</th>
                                <th>Perempuan</th>
                                <th>Jumlah KK</th>
                                <th>Luas Wilayah (Ha)</th>
                                <th>RT</th>
                                <th>RW</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($statistik as $stat)
                                <tr>
                                    <td>{{ $stat->tahun }}</td>
                                    <td>{{ number_format($stat->jumlah_penduduk) }}</td>
                                    <td>{{ number_format($stat->jumlah_laki_laki) }} ({{ round($stat->persentase_laki_laki, 2) }}%)</td>
                                    <td>{{ number_format($stat->jumlah_perempuan) }} ({{ round($stat->persentase_perempuan, 2) }}%)</td>
                                    <td>{{ number_format($stat->jumlah_kk) }}</td>
                                    <td>{{ number_format($stat->luas_wilayah) }}</td>
                                    <td>{{ $stat->jumlah_rt }}</td>
                                    <td>{{ $stat->jumlah_rw }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info">Data statistik belum tersedia</div>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if($latestStat && $statistik->isNotEmpty())
            // 1. Persiapkan Data
            const statistikData = @json($statistik->sortBy('tahun')->values());
            const tahun = statistikData.map(item => item.tahun.toString()); // Pastikan string
            const penduduk = statistikData.map(item => item.jumlah_penduduk);
            const lakilaki = {{ $latestStat->jumlah_laki_laki }};
            const perempuan = {{ $latestStat->jumlah_perempuan }};

            // 2. Chart Komposisi Gender
            const genderCtx = document.getElementById('genderChart');
            if (genderCtx) {
                new Chart(genderCtx, {
                    type: 'pie',
                    data: {
                        labels: ['Laki-laki', 'Perempuan'],
                        datasets: [{
                            data: [lakilaki, perempuan],
                            backgroundColor: ['#36a2eb', '#ff6384'],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const total = context.dataset.data.reduce((a, b) => a + b);
                                        const percentage = Math.round((context.raw / total) * 100);
                                        return `${context.label}: ${context.raw} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 3. Chart Perkembangan Penduduk
            const populationCtx = document.getElementById('populationChart');
            if (populationCtx) {
                new Chart(populationCtx, {
                    type: 'line',
                    data: {
                        labels: tahun,
                        datasets: [{
                            label: 'Jumlah Penduduk',
                            data: penduduk,
                            borderColor: '#4bc0c0',
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: false,
                                grace: '10%',
                                ticks: {
                                    callback: function(value) {
                                        return value.toLocaleString();
                                    }
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `${context.dataset.label}: ${context.raw.toLocaleString()}`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        @endif
    });
</script>
@endpush
@endsection