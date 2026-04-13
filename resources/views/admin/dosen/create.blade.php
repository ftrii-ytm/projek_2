@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3>From Tambah Data Dosen</h3>
            <form action="{{url('dosens')}}" method="POST" enctype="multipart/form-data"  class="form-control">
                @csrf
                <div class="form-group">
                    <label for="nidn">NIDN</label>
                    <input type="number" class="form-control" @error('nidn') is-invalid @enderror id="nidn" name='nidn' value="{{old('nidn')}}">
                </div>
                <div class="form-group">
                    <label for="nama_dosen">Nama Dosen</label>
                    <input type="text" class="form-control"  @error('nama_dosen') is-invalid @enderror id="nama_dosen"name="nama_dosen" value="{{old('nama_dosen')}}">
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea name="alamat" id="alamat" cols="30" rows="10" class="form-control"  @error('alamat') is-invalid @enderror>{{old('alamat')}}</textarea>
                </div>
                <div class="form-group">
                    <label for="no_telp">No Telpon</label>
                    <input type="number" class="form-control"  @error('no_telp') is-invalid @enderror id="no_telp"name="no_telp"  value="{{old('no_telp')}}">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" @error('email') is-invalid @enderror id="email"name="email"  value="{{old('email')}}">
                </div>
                <button type="submit" class="btn btn-md btn-primary">simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection