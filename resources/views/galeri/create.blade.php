@extends('layouts.app')

@section('content')

<style>
    .create-container {
        max-width: 700px;
        margin: 140px auto 60px;
        background: white;
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        border: 1px solid #eee;
        font-family: 'Montserrat', sans-serif;
    }

    .create-title {
        font-size: 32px;
        font-weight: 700;
        color: #31326F;
        margin-bottom: 25px;
        text-align: center;
    }

    label {
        font-weight: 600;
        color: #31326F;
        margin-bottom: 6px;
        display: block;
    }

    .form-control {
        padding: 12px 15px;
        border-radius: 12px;
        border: 1px solid #ccc;
        font-size: 15px;
        transition: .3s;
    }

    .form-control:focus {
        border-color: #31326F;
        box-shadow: 0 0 0 3px rgba(49,50,111,0.2);
    }

    .btn-save {
        background: #31326F;
        border: none;
        padding: 12px 22px;
        color: white;
        font-weight: 600;
        border-radius: 10px;
        transition: .3s;
        width: 100%;
        font-size: 16px;
        margin-top: 5px;
    }

    .btn-save:hover {
        opacity: .85;
        transform: translateY(-2px);
    }

    .btn-back {
        margin-top: 15px;
        display: block;
        text-align: center;
        text-decoration: none;
        font-weight: 600;
        color: #31326F;
        transition: .3s;
    }

    .btn-back:hover {
        color: #1d1e4d;
    }

    .error-text {
        color: #d9534f;
        font-size: 13px;
        margin-top: 3px;
        margin-bottom: 10px;
        display: block;
    }
</style>

<div class="create-container">

    <h2 class="create-title">Tambah Foto Baru</h2>

    <form 
        action="{{ route('galeri.store') }}" 
        method="POST" 
        enctype="multipart/form-data"
    >
        @csrf

        {{-- Judul --}}
        <label>Judul</label>
        <input 
            type="text" 
            name="judul" 
            class="form-control mb-1"
            value="{{ old('judul') }}"
            required
        >
        @error('judul')
            <span class="error-text">{{ $message }}</span>
        @enderror


        {{-- ⭐ Kategori --}}
        <label class="mt-3">Kategori</label>
        <select name="kategori" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="Kegiatan">Kegiatan</option>
            <option value="Prestasi">Prestasi</option>
            <option value="Lainnya">Lainnya</option>
        </select>
        @error('kategori')
            <span class="error-text">{{ $message }}</span>
        @enderror


        {{-- Foto --}}
        <label class="mt-3">Foto</label>
        <input 
            type="file" 
            name="foto" 
            class="form-control mb-1" 
            required
        >
        @error('foto')
            <span class="error-text">{{ $message }}</span>
        @enderror

        <button class="btn-save mt-3">Simpan</button>
    </form>

    <a href="{{ route('galeri.index') }}" class="btn-back">← Kembali ke Galeri</a>

</div>

@endsection
