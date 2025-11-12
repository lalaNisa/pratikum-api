@extends('layout.app')
@section('content')




<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Daftar Prodi</h1>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
</div>

<div class="card-body">

<form action="{{ route('prodi.update') }}" method="post">
    @csrf
  <div class="form-group">
    <label for="kode_prodi">Kode Prodi</label>
    <input type="text" class="form-control" value="{{ $prodi->kode_prodi }} " name="kode="nama_prodi" placeholder="Masukkan Kode Prodi">
     placeholder
    @error('kode_prodi')
        <small class="text-danger">{{$message}}</small>
    @enderror
  </div>


  <div class="form-group">
    <label for="fakultas_prodi">Fakultas</label>
    <input type="text" class="form-control" id="kode_prodi" name="kode_prodi" placeholder="Masukkan Kode Prodi">
    @error('kode_Prodi')
        <small class="text-danger">{{$message}}</small>
    @enderror
    </div>
</div>

  <div class="form-group">
    <label for="exampleFormControlSelect1">Example select</label>
    <select class="form-control" id="exampleFormControlSelect1">

        @foreach ($fakultas as $item )
        <option value="{{ $item->id }}" >{{ $item->nama_fakultas }}</option> 
        @endforeach
      
      
    </select>
  </div>

<div class="form-program">
    <button type="submit" class="btn btn-primary">Tambah</button>
</div>


@endsection
