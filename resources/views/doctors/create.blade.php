@extends('layouts.layout')

@section('content')
<h3 class="fw-bold mb-3">➕ Tambah Dokter</h3>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="/doctors" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Dokter</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Spesialisasi</label>
                <input type="text" name="specialization" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Telepon</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="/doctors" class="btn btn-secondary">Kembali</a>
        </form>

    </div>
</div>
@endsection
