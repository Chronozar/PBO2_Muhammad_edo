@extends('layouts.layout')

@section('content')
<div class="container mt-4">

    <a href="{{ route('pets.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Detail Hewan</h4>
        </div>

        <div class="card-body">

            <div class="row">
                <div class="col-md-4">
                    @if($pet->photo)
                        <img src="{{ asset('storage/'.$pet->photo) }}" class="img-fluid rounded">
                    @else
                        <img src="https://via.placeholder.com/300" class="img-fluid rounded">
                    @endif
                </div>

                <div class="col-md-8">
                    <p><strong>Nama Hewan:</strong> {{ $pet->name }}</p>
                    <p><strong>Jenis:</strong> {{ $pet->type }}</p>
                    <p><strong>Ras:</strong> {{ $pet->breed }}</p>

                    <p><strong>Pemilik:</strong>  
                        {{ $pet->owner->name }}  
                        <br> <small class="text-muted">Telp: {{ $pet->owner->phone }}</small>
                    </p>

                    <p><strong>Dokter Pemeriksa:</strong><br>
                        @if($pet->doctor)
                            {{ $pet->doctor->name }}  
                            <br> <small class="text-muted">{{ $pet->doctor->specialist }}</small>
                        @else
                            <span class="text-danger">Belum diperiksa dokter</span>
                        @endif
                    </p>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
