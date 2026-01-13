@extends('layouts.layout')

@section('content')
<h3 class="fw-bold mb-3">➕ Tambah Pemilik</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="/owners" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Pemilik</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control"></textarea>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="/owners" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection
