@extends('layouts.layout')

@section('content')
<h3 class="fw-bold mb-4">✏️ Edit Pemilik</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('owners.update', $owner->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" value="{{ $owner->name }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Telepon</label>
                <input type="text" name="phone" value="{{ $owner->phone }}" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control">{{ $owner->address }}</textarea>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('owners.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
