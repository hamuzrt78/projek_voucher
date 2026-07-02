@extends('layouts.admin')
@section('title', 'Edit Role')
@section('page-title', 'Edit Role')

@section('content')
<div class="card card-warning col-md-6">
    <div class="card-header"><h3 class="card-title">Form Edit Role</h3></div>
    <form action="{{ route('roles.update', $role->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Nama Role</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $role->name) }}" required>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-warning">Update</button>
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
