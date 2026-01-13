@extends('layouts.layout')

@section('content')
<div class="hero text-center mb-4">
    <h1 class="fw-bold">🐈Tentang Klinik Hewan</h1>
    <p class="mt-2">Sistem Informasi Manajemen PetCare</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <h4 class="fw-bold">🐾 Apa itu Klinik Hewan?</h4>
        <p>
            Klinik Hewan adalah sistem manajemen sederhana untuk mengelola data hewan,
            pemilik, dan layanan perawatan. Dibangun menggunakan Laravel 12 dan Bootstrap 5.
        </p>

        <h4 class="fw-bold mt-4">🎯 Fitur Utama</h4>
        <ul>
            <li>Manajemen Data Hewan</li>
            <li>Manajemen Data Pemilik</li>
            <li>Upload Foto Hewan</li>
            <li>Halaman Dashboard yang rapi</li>
        </ul>

        <h4 class="fw-bold mt-4">👨‍💻 Teknologi</h4>
        <ul>
            <li>Laravel 12</li>
            <li>Bootstrap 5</li>
            <li>Blade Template Engine</li>
        </ul>

    </div>
</div>
@endsection
