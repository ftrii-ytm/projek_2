 @extends('layouts.app')

@section('content')
<div class="container">
    <div class="col-lg-12 col-xl-12">
        <h2>Data Mahasiswa</h2>
        <div class="mb-3">
            <a href="{{ url('mahasiswa/create') }}" class="btn btn-primary btn-md rounded">Tambah Data</a>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">NIM</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Nama Mahasiswa</th>
                    <th scope="col">Prodi</th>
                    <th scope="col">Alamat</th>
                    <th scope="col">Email</th>
                    <th scope="col">Nomor Telepon</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mahasiswa as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nim }}</td>
                    <td>
                     @if($item->foto)
                   <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto Mahasiswa" width="200">
                      @else
                     <p>Tidak ada foto</p>
                   @endif</td>
                    <td>{{ $item->nama_mahasiswa }}</td>
                    <td>{{ $item->prodi->nama_prodi }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->no_telp }}</td>
                    <td>{{ $item->email }}</td>
                    <td class="text-center">
                        <a href="{{ url('mahasiswa/' . $item->id . '/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ url('mahasiswa/' . $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah data akan dihapus?')">
                            @method('delete')
                            @csrf
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection