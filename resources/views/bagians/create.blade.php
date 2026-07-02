@extends('layouts.admin')
@section('title', 'Tambah Bagian')
@section('page-title', 'Tambah Bagian')

@section('content')
<div class="card card-primary col-md-6">
    <div class="card-header"><h3 class="card-title">Form Bagian</h3></div>
    <form action="{{ route('bagians.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Nama Bagian</label>
                <input type="text" name="nama_bagian" class="form-control" value="{{ old('nama_bagian') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kode Bagian</label>
                <input type="text" name="kode_bagian" class="form-control" value="{{ old('kode_bagian') }}" required placeholder="Contoh: IT, SEK, OPS">
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('bagians.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
