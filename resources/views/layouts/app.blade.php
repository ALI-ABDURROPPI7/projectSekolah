<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Profil Sekolah')</title>

    {{-- Bootstrap (opsional, bisa dipakai hanya untuk grid) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- CSS Custom --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        /* Layout dasar */
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fa; /* abu muda lembut */
            color: #333;
        }


        /* Sidebar kiri */
        .sidebar {
            width: 240px;
            background: #ffffff;
            border-right: 1px solid #e0e0e0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar .brand {
            padding: 20px;
            font-size: 20px;
            font-weight: bold;
            color: #2563eb; /* biru */
            border-bottom: 1px solid #e0e0e0;
        }

        .sidebar .nav {
            display: flex;
            flex-direction: column;
            padding: 10px 0;
        }

        .sidebar .nav a {
            padding: 12px 20px;
            text-decoration: none;
            color: #444;
            transition: background 0.3s, color 0.3s;
        }

        .sidebar .nav a:hover {
            background: #e6f0ff;
            color: #2563eb;
        }

        .sidebar .btn-login {
            margin: 15px 20px;
            text-align: center;
            display: block;
            padding: 10px;
            background: #2563eb;
            color: #fff !important;
            border-radius: 6px;
        }

        .sidebar-footer {
            text-align: center;
            font-size: 12px;
            padding: 12px;
            background: #f0f0f0;
            color: #666;
        }

        /* Konten utama */
        .content {
            flex: 1;
            padding: 40px;
        }

        /* Hero section */
        .hero {
            background: linear-gradient(to right, #dbeafe, #e0e7ff, #ede9fe);
            border-radius: 16px;
            padding: 60px 30px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }

        .hero h1 {
            font-size: 36px;
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        .hero span {
            color: #d97706; /* kuning tua */
        }

        .hero p {
            font-size: 18px;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Kartu Profil */
        .card-box {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .card-box h3 {
            color: #2563eb;
            font-size: 20px;
            margin-bottom: 10px;
        }

        /* Footer halaman */
        .footer {
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
            padding: 20px;

            display: flex;
            justify-content: center; /* horizontal center */
            align-items: center;     /* vertical center */
            flex-direction: column;  /* biar teks/icon ditumpuk ke bawah */

            font-size: 14px;
            color: #555;
            text-align: center;
        }

    </style>
</head>
<body>
    <div class="layout">
        {{-- Sidebar kiri --}}
        <aside class="sidebar">
            <h2 class="brand">SMP Integral</h2>
            <nav class="nav">
                <a href="/">Beranda</a>
                <a href="#">Berita</a>
                <a href="#">Galeri</a>
                <a href="#">Guru</a>
                <a href="#">Ekstrakurikuler</a>
                <a href="/login" class="btn-login">Login</a>
            </nav>
            <footer class="sidebar-footer">
                © {{ date('Y') }} SMP Integral
            </footer>
        </aside>

        {{-- Konten --}}
        <main class="content">
            @yield('content')
        </main>
        @include('layouts.footter')
    </div>
</body>
</html>
