<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Favicon -->
    @if($desaProfile = \App\Models\DesaProfile::first())
        @if($desaProfile->logo)
            <link rel="icon" href="{{ asset('storage/' . $desaProfile->logo) }}" type="image/png">
        @endif
    @endif
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('{{ asset('images/desa-bg.jpg') }}');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 30px;
        }
        .stat-card {
            border-left: 5px solid #0d6efd;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        footer {
            background-color: #343a40;
            color: white;
            padding: 30px 0;
            margin-top: 50px;
        }
        .berita-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                    @if($desaProfile = \App\Models\DesaProfile::first())
                        @if($desaProfile->logo)
                            <img src="{{ asset('storage/' . $desaProfile->logo) }}" alt="Logo Desa">
                        @endif
                        <span>{{ $desaProfile->nama_desa ?? 'Website Desa' }}</span>
                    @else
                        <span>Website Desa</span>
                    @endif
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}" href="{{ route('profil') }}">Profil Desa</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('statistik') ? 'active' : '' }}" href="{{ route('statistik') }}">Statistik</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('berita*') ? 'active' : '' }}" href="{{ route('berita') }}">Berita</a>
                        </li>
                    </ul>
                    <ul class="navbar-nav">
                        @auth
                            @if(auth()->user()->isAdmin())
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
                                </li>
                            @endif
                            <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
        {{ auth()->user()->name }}
    </a>
    
    <ul class="dropdown-menu">
        <li>
            <!-- FORM LOGOUT -->
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
                <button type="submit" class="dropdown-item">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">Login</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Register</a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer>
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <h5>Tentang Desa</h5>
                        @if($desaProfile = \App\Models\DesaProfile::first())
                            <p>{{ $desaProfile->nama_desa }}, Kec. {{ $desaProfile->kecamatan }}, Kab. {{ $desaProfile->kabupaten }}</p>
                            <p>{{ $desaProfile->alamat }}</p>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <h5>Kontak Kami</h5>
                        @if($desaProfile)
                            <p><i class="bi bi-telephone"></i> {{ $desaProfile->telepon }}</p>
                            <p><i class="bi bi-envelope"></i> {{ $desaProfile->email }}</p>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <h5>Tautan Cepat</h5>
                        <ul class="list-unstyled">
                            <li><a href="{{ route('home') }}" class="text-white">Beranda</a></li>
                            <li><a href="{{ route('profil') }}" class="text-white">Profil Desa</a></li>
                            <li><a href="{{ route('statistik') }}" class="text-white">Statistik</a></li>
                            <li><a href="{{ route('berita') }}" class="text-white">Berita</a></li>
                        </ul>
                    </div>
                </div>
                <hr class="bg-light">
                <div class="text-center">
                    <p class="mb-0">&copy; {{ date('Y') }} Website Desa. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>

    <!-- Scripts -->
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> --}}
    <script>
//     // Inisialisasi dropdown manual jika diperlukan
//     document.addEventListener('DOMContentLoaded', function() {
//         var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'))
//         var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
//             return new bootstrap.Dropdown(dropdownToggleEl)
//         })
//     });
// </script>
// <!-- Script untuk handle logout -->
// <script>
// document.addEventListener('DOMContentLoaded', function() {
//     // Pastikan form ter-submit
//     document.getElementById('logout-form')?.addEventListener('submit', function(e) {
//         e.preventDefault();
//         this.submit();
//     });
// });
</script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('scripts')
</body>
</html>