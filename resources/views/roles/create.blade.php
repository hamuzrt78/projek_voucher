@extends('layouts.admin')
@section('title', 'Tambah Role')
@section('page-title', 'Tambah Role')

@section('content')
<div class="card card-primary col-md-6">
    <div class="card-header"><h3 class="card-title">Form Role</h3></div>
    <form action="{{ route('roles.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Nama Role</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Contoh: Admin, User, Manager">
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
