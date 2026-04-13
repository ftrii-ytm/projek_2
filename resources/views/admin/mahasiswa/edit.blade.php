@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3>Form Edit Data Mahasiswa</h3>
            <form action="{{ url('mahasiswa/'.$mahasiswa->id) }}" method="POST" enctype="multipart/form-data" class="form-control">
                @csrf
                @method('PUT') <!-- Add this line to specify the PUT method -->
                
                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="number" class="form-control @error('nim') is-invalid @enderror" id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim) }}">
                </div>
                <div class="form-group">
                    <label for="nama_mahasiswa">Nama Mahasiswa</label>
                    <input type="text" class="form-control @error('nama_mahasiswa') is-invalid @enderror" id="nama_mahasiswa" name="nama_mahasiswa" value="{{ old('nama_mahasiswa', $mahasiswa->nama_mahasiswa) }}">
                </div>
                <div class="form-group">
                    <label for="prodi_id">Prodi</label>
                    <select name="prodi_id" class="form-control">
                        @foreach($prodis as $prodi)
                            <option value="{{ $prodi->id }}" {{ $mahasiswa->prodi_id == $prodi->id ? 'selected' : '' }}>
                                {{ $prodi->nama_prodi }}
                            </option>
                        @endforeach
                    </select>                    
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea name="alamat" id="alamat" cols="30" rows="10" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $mahasiswa->email) }}">
                </div>
                <div class="form-group">
                    <label for="no_telp">No Telepon</label>
                    <input type="number" class="form-control @error('no_telp') is-invalid @enderror" id="no_telp" name="no_telp" value="{{ old('no_telp', $mahasiswa->no_telp) }}">
                </div>
                <br>
                <button type="submit" class="btn btn-md btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection