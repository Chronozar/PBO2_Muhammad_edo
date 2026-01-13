@extends('layouts.layout')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Daftar Hewan</h3>

    <a href="{{ route('pets.create') }}" class="btn btn-primary mb-3">+ Tambah Hewan</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Ras</th>
                <th>Owner</th>
                <th>Dokter Pemeriksa</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($pets as $p)
            <tr>
                <td>
                    @if($p->photo)
                    <img src="{{ asset('storage/'.$p->photo) }}" width="60">
                    @else
                    -
                    @endif
                </td>

                <td>{{ $p->name }}</td>
                <td>{{ $p->type }}</td>
                <td>{{ $p->breed }}</td>
                <td>{{ $p->owner->name }}</td>
                <td>{{ $p->doctor->name ?? '-' }}</td>

                <td>
                    <a href="{{ route('pets.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('pets.destroy', $p->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>
</div>
@endsection
