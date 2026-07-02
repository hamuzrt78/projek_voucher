@extends('layouts.admin')
@section('title', 'Data Bagian')
@section('page-title', 'Data Bagian')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Bagian</h3>
        <div class="card-tools">
            <a href="{{ route('bagians.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah Bagian
            </a>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Bagian</th>
                    <th>Kode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bagians as $i => $b)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $b->nama_bagian }}</td>
                    <td><span class="badge text-bg-secondary">{{ $b->kode_bagian }}</span></td>
                    <td>
                        <a href="{{ route('bagians.edit', $b->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('bagians.destroy', $b->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
