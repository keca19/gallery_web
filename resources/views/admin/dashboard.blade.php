@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4 fw-bold">Dashboard Admin</h2>

    <div class="row">
        <!-- Total Foto -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center py-4">
                    <h5 class="fw-semibold">Total Foto</h5>
                    <h2 class="fw-bold text-primary">{{ $totalPhotos ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <!-- Total Album -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center py-4">
                    <h5 class="fw-semibold">Total Album</h5>
                    <h2 class="fw-bold text-success">{{ $totalAlbums ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <!-- Total User -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center py-4">
                    <h5 class="fw-semibold">Total User</h5>
                    <h2 class="fw-bold text-danger">{{ $totalUsers ?? 0 }}</h2>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
