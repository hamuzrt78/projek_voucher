@extends('layouts.admin')
@section('title', 'Edit Bagian')
@section('page-title', 'Edit Bagian')

@section('content')
<div class="card card-warning col-md-6">
    <div class="card-header"><h3 class="card-title">Form Edit Bagian</h3></div>
    <form action="{{ route('bagians.update', $bagian->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Nama Bagian</label>
                <input type="text" name="nama_bagian" class="form-control" value="{{ old('nama_bagian', $bagian->nama_bagian) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kode Bagian</label>
                <input type="text" name="kode_bagian" class="form-control" value="{{ old('kode_bagian', $bagian->kode_bagian) }}" required>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-warning">Update</button>
            <a href="{{ route('bagians.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
