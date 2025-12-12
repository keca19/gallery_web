@extends('layouts.app')

@section('content')

<style>
    body {
        font-family: 'Montserrat', sans-serif;
        background: #ffffff;
    }

    .galeri-container {
        max-width: 1200px;
        margin: 120px auto 50px;
        padding: 0 25px;
    }

    .galeri-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
    }

    .galeri-header h2 {
        font-size: 32px;
        font-weight: 700;
        color: #31326F;
    }

    .btn-add {
        background: #31326F;
        padding: 10px 20px;
        border-radius: 8px;
        color: white;
        text-decoration: none;
        transition: .3s;
        font-weight: 600;
    }

    .btn-add:hover { opacity: .85; }

    .logout-btn {
        background: #d62828;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        margin-left: 15px;
        transition: .3s;
    }
    .logout-btn:hover { opacity: .85; }

    /* ⭐ FILTER STYLE */
    .filter-box {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
    }

    .filter-select {
        padding: 10px 14px;
        border: 1px solid #ccc;
        border-radius: 10px;
        background: #fff;
        min-width: 220px;
        transition: .25s;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }

    .filter-select:focus {
        border-color: #31326F;
        box-shadow: 0 0 0 3px rgba(49,50,111,0.2);
    }

    .btn-filter {
        background: #31326F;
        padding: 10px 18px;
        border-radius: 10px;
        color: white;
        border: none;
        transition: .25s;
        font-weight: 600;
    }

    .btn-filter:hover { opacity: .85; }

    /* GRID */
    .galeri-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
    }

    @media (max-width: 992px) {
        .galeri-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 576px) {
        .galeri-grid { grid-template-columns: repeat(1, 1fr); }
    }

    /* CARD */
    .galeri-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        overflow: hidden;
        transition: .3s;
        border: 1px solid #e8e8e8;
    }

    .galeri-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.12);
    }

    .galeri-img {
        width: 100%;
        height: 190px;
        object-fit: cover;
    }

    .galeri-body {
        padding: 18px;
        text-align: center;
    }

    .galeri-title {
        font-size: 17px;
        font-weight: 600;
        color: #31326F;
        margin-bottom: 6px;
    }

    .upload-date {
        font-size: 13px;
        color: #666;
        margin-top: -5px;
        margin-bottom: 12px;
    }

    /* ACTION */
    .btn-action {
        display: block;
        width: 100%;
        padding: 8px;
        border-radius: 8px;
        margin-top: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: .3s;
        text-decoration: none;
        text-align: center;
    }

    .btn-edit {
        background: #31326F;
        color: white;
    }

    .btn-delete {
        background: #ff3b3b;
        color: white;
        border: none;
    }

</style>


<div class="galeri-container">

    <!-- HEADER -->
    <div class="galeri-header">
        <h2>Galeri Foto</h2>

        <div style="display:flex; align-items:center;">
            @if(session('admin'))
                <a href="{{ route('galeri.create') }}" class="btn-add">+ Tambah Foto</a>
                <a href="{{ route('logout') }}" class="logout-btn" onclick="return confirm('Yakin mau logout?')">
                    Logout
                </a>
            @endif
        </div>
    </div>

    <!-- ⭐ FILTER KATEGORI (VERSI BAGUS) -->
    <form method="GET" action="{{ route('galeri.index') }}" class="filter-box">

        <select name="kategori" class="filter-select">

            <option value="">Semua Kategori</option>

            <option value="Kegiatan" {{ request('kategori') == 'Kegiatan' ? 'selected' : '' }}>
                Kegiatan
            </option>

            <option value="Prestasi" {{ request('kategori') == 'Prestasi' ? 'selected' : '' }}>
                Prestasi
            </option>

            <option value="Lainnya"  {{ request('kategori') == 'Lainnya' ? 'selected' : '' }}>
                Lainnya
            </option>

        </select>

        <button class="btn-filter">Cari</button>

    </form>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- GRID -->
    <div class="galeri-grid">

        @forelse ($data as $item)

            <div class="galeri-card">
                
                <img src="{{ asset('uploads/galeri/'.$item->foto) }}" class="galeri-img">

                <div class="galeri-body">

                    <div class="galeri-title">{{ $item->judul }}</div>

                    <div class="upload-date">
                        Diunggah: {{ $item->created_at->format('d M Y') }}
                    </div>

                    @if(session('admin'))
                        <a href="{{ route('galeri.edit', $item->id) }}" class="btn-action btn-edit">Edit</a>

                        <form action="{{ route('galeri.destroy', $item->id) }}" method="POST" 
                            onsubmit="return confirm('Hapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn-action btn-delete">Hapus</button>
                        </form>
                    @endif

                </div>
            </div>

        @empty

            <p style="grid-column: 1 / -1; text-align:center; color:#999; font-size:17px; margin-top:20px;">
                Belum ada foto.
            </p>

        @endforelse

    </div>

</div>

@endsection
