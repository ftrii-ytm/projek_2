@extends('layouts.app')

@section('content')
<div class="container">
    <div class="col-lg-12 col-xl-12">
        <h2>Data Dosen</h2>
        <div class="mb-3">
            <a href="{{ url('dosens/create') }}" class="btn btn-primary btn-md rounded">Tambah Data</a>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">NIDN</th>
                    <th scope="col">Nama Dosen</th>
                    <th scope="col">Alamat</th>
                    <th scope="col">Nomor Telpon</th>
                    <th scope="col">Email</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dosens as $item)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $item->nidn }}</td>
                    <td>{{ $item->nama_dosen }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->no_telp }}</td>
                    <td>{{ $item->email }}</td>
                    <td>
                        <a href="{{url('dosens/'.$item->id. '/edit')}}" class="btn btn-sm btn-warning">edit</a>
                        <form action="{{url('dosens/'.$item->id)}}" method="POST" class="d-inline" onsubmit="return confirm('apakah data akan di hapus?')">
                          @method('delete')
                          @csrf
                          <button class="btn btn-sm btn-danger">delete</button>
                        </form>
                      </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection