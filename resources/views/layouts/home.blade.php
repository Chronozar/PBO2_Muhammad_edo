@extends('layout')

@section('content')
<div class="hero mb-4 text-center">
    <h1 class="fw-bold">Selamat Datang di Klinik Hewan</h1>
    <p class="lead">Sistem Manajemen PetCare Berbasis Web</p>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h4>🐶 Data Hewan</h4>
                <p>Kelola data semua hewan yang terdaftar di klinik</p>
                <a href="/pets" class="btn btn-primary">Lihat</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h4>👤 Pemilik</h4>
                <p>Kelola informasi pemilik hewan</p>
                <a href="/owners" class="btn btn-primary">Lihat</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h4>📌 Layanan</h4>
                <p>Daftar layanan pemeriksaan dan perawatan hewan</p>
                <a href="#" class="btn btn-primary">Detail</a>
            </div>
        </div>
    </div>
</div>
@endsection
