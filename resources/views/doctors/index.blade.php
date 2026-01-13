@extends('layouts.layout')

@section('content')
<h3 class="fw-bold mb-3">👨‍⚕️ Data Dokter</h3>

<a href="/doctors/create" class="btn btn-primary mb-3">➕ Tambah Dokter</a>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nama Dokter</th>
                    <th>Spesialisasi</th>
                    <th>Telepon</th>
                    <th width="150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($doctors as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->name }}</td>
                    <td>{{ $d->specialization }}</td>
                    <td>{{ $d->phone }}</td>
                    <td>
                        <a href="/doctors/{{ $d->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
                        <form action="/doctors/{{ $d->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus dokter ini?')" 
                                    class="btn btn-sm btn-danger">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
