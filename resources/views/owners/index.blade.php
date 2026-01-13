@extends('layouts.layout')

@section('content')
<h3 class="fw-bold mb-3">👥 Data Pemilik Hewan</h3>

<a href="/owners/create" class="btn btn-primary mb-3">+ Tambah Pemilik</a>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($owners as $o)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $o->name }}</td>
                    <td>{{ $o->phone }}</td>
                    <td>{{ $o->address }}</td>
                    <td>
                        <a href="/owners/{{ $o->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                        <form action="/owners/{{ $o->id }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus pemilik ini?')">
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
