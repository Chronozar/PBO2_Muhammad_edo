@extends('layouts.layout')

@section('content')
<div class="container mt-4">
    <h3>Edit Hewan</h3>

    <form action="{{ route('pets.update', $pet->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Owner</label>
            <select name="owner_id" class="form-select">
                @foreach($owners as $o)
                <option value="{{ $o->id }}" 
                    @if($pet->owner_id == $o->id) selected @endif>
                    {{ $o->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Dokter Pemeriksa</label>
            <select name="doctor_id" class="form-select">
                <option value="">-- Tidak Ada --</option>
                @foreach($doctors as $d)
                <option value="{{ $d->id }}" 
                    @if($pet->doctor_id == $d->id) selected @endif>
                    {{ $d->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nama Hewan</label>
            <input type="text" name="name" class="form-control" value="{{ $pet->name }}">
        </div>

        <div class="mb-3">
            <label>Jenis</label>
            <input type="text" name="type" class="form-control" value="{{ $pet->type }}">
        </div>

        <div class="mb-3">
            <label>Ras</label>
            <input type="text" name="breed" class="form-control" value="{{ $pet->breed }}">
        </div>

        <div class="mb-3">
            <label>Foto Lama</label><br>
            @if($pet->photo)
            <img src="{{ asset('storage/'.$pet->photo) }}" width="80">
            @else
            Tidak ada foto
            @endif
        </div>

        <div class="mb-3">
            <label>Ganti Foto</label>
            <input type="file" name="photo" class="form-control">
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
