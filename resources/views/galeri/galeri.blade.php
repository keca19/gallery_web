@extends('layouts.app')

@section('content')

 <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">

        *

<style>
 { box-sizing: border-box; }
        body { margin: 0; font-family: 'Montserrat', sans-serif; background: #ffffff; }
    
        /* NAVBAR */
        .navbar {
            width: 100%;
            background: #31326F;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            position: fixed;
            top: 0;
            z-index: 1000;
        }
        .navbar a { color: white; text-decoration: none; margin-left: 25px; font-weight: 500; }
        .navbar a:hover { opacity: 0.8; }

    .gallery-header {
        background: url('/img/header2.jpg');
        background-size: cover;
        background-position: center;
        padding: 80px 20px;
        text-align: center;
        color: white;
        font-weight: bold;
    }

    .gallery-header h1 {
        font-size: 48px;
        text-shadow: 0 4px 10px rgba(0,0,0,0.5);
    }

    .gallery-container {
        padding: 40px 20px;
        max-width: 1200px;
        margin: auto;
    }

    .add-btn {
        background: #3b2a71;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
    }

    .add-btn:hover {
        background: #2a1f5a;
        color: white;
    }

    .photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 25px;
        margin-top: 25px;
    }

    .photo-card {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: 0.25s;
    }

    .photo-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .photo-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .photo-title {
        padding: 15px;
        font-size: 18px;
        font-weight: bold;
        color: #333;
    }

    .empty-box {
        padding: 50px;
        text-align: center;
        color: #777;
        font-style: italic;
        font-size: 18px;
    }
</style>

<body>

<!-- NAVBAR -->
    <div class="navbar">
        <div class="logo">GALERI SEKOLAH</div>
        <div>
            <a href="/">Beranda</a>
            <a href="/galeri">Galeri</a>
            
        </div>
    </div>
<div class="gallery-header">
    <h1>Galeri Sekolah</h1>
</div>

<div class="gallery-container">
    <div class="text-end mb-4">

    @if(session('admin'))
        <a href="{{ route('logout') }}"
           onclick="return confirm('Yakin mau logout?')"
           class="btn btn-danger mb-2"
           style="margin-right: 5px;">
            Logout Admin
        </a>
    @endif

    <a href="{{ route('galeri.create') }}" class="btn btn-primary">+ Tambah Foto</a>
</div>


    @auth
        <a href="{{ route('galeri.create') }}" class="add-btn">+ Tambah Foto</a>
    @endauth

    @if ($data->count() == 0)
        <div class="empty-box">
            Belum ada foto.
        </div>
    @else
        <div class="photo-grid">

            @foreach ($data as $item)
                <div class="photo-card">
                    <img src="{{ asset('uploads/' . $item->foto) }}" alt="{{ $item->judul }}">
                    <div class="photo-title">{{ $item->judul }}</div>
                </div>
            @endforeach

        </div>
    @endif
</div>

</body>
@endsection