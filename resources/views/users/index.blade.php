@extends('layouts.admin')
@section('title', 'Data User')
@section('page-title', 'Data User')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar User</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-success btn-sm me-1" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-file-earmark-excel"></i> Import Excel
            </button>
            <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah User
            </a>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Bagian</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $u)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->username }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->bagian->nama_bagian ?? '-' }}</td>
                    <td>
                        @foreach($u->getRoleNames() as $role)
                            <span class="badge text-bg-primary">{{ $role }}</span>
                        @endforeach
                    </td>
                    <td>
                        @if($u->status === 'active')
                            <span class="badge text-bg-success">Active</span>
                        @else
                            <span class="badge text-bg-danger">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('users.edit', $u->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        @if($u->id !== auth()->id())
                        <form action="{{ route('users.destroy', $u->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('users.import') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="importModalLabel">Import Data User dari Excel</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
                <label for="file" class="form-label">Pilih File Excel (.xlsx, .xls, .csv)</label>
                <input class="form-control" type="file" id="file" name="file" required accept=".xlsx,.xls,.csv">
            </div>
            <div class="alert alert-info">
                <strong>Format Kolom Excel:</strong><br>
                nama | username | email | password | bagian | role | status<br><br>
                <small>* Pastikan baris pertama adalah header.<br>* Kolom password, bagian, role (default: User), status (default: active) opsional.</small>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success"><i class="bi bi-upload"></i> Import Data</button>
          </div>
      </form>
    </div>
  </div>
</div>
@endsection
