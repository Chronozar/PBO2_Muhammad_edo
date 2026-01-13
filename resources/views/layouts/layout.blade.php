<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Klinik Hewan' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #1d4ed8;
            --primary-dark: #1e40af;
        }

        body {
            padding-top: 70px;
            background: #f0f4ff;
        }

        .navbar-custom {
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
        }

        .nav-link.active {
            font-weight: 600;
            color: #ffeaa7 !important;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top shadow">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/pets">🐾 Klinik Hewan</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('pets*') ? 'active' : '' }}" href="/pets">
                        Data Hewan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('owners*') ? 'active' : '' }}" href="/owners">
                        Pemilik
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('doctors*') ? 'active' : '' }}" href="/doctors">
                        Dokter
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="/about">
                        Tentang
                    </a>
                </li>

                {{-- LOGOUT (HANYA SAAT LOGIN) --}}
                @auth
                    <li class="nav-item ms-3">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="btn btn-danger btn-sm px-3"
                                    onclick="return confirm('Yakin ingin logout?')">
                                Logout
                            </button>
                        </form>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>

<!-- CONTENT -->
<div class="container py-4">
    @yield('content')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
