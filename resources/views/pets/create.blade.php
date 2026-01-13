@extends('layouts.layout')

@section('content')
<div class="container mt-4">
    <h3>Tambah Hewan</h3>

    <form action="{{ route('pets.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Owner</label>
            <select name="owner_id" class="form-select">
                @foreach($owners as $o)
                <option value="{{ $o->id }}">{{ $o->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Dokter Pemeriksa</label>
            <select name="doctor_id" class="form-select">
                <option value="">-- Tidak Ada --</option>
                @foreach($doctors as $d)
                <option value="{{ $d->id }}">{{ $d->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nama Hewan</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Jenis</label>
            <input type="text" name="type" class="form-control">
        </div>

        <div class="mb-3">
            <label>Ras</label>
            <input type="text" name="breed" class="form-control">
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="photo" class="form-control">
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
