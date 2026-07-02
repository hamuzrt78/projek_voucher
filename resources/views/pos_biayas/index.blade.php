@extends('layouts.admin')
@section('title', 'Data Pos Biaya')
@section('page-title', 'Data Pos Biaya')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Pos Biaya</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-success btn-sm me-1" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-file-earmark-excel"></i> Import Excel
            </button>
            <a href="{{ route('pos_biayas.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah Pos Biaya
            </a>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>ID Biaya</th>
                    <th>Nama Biaya</th>
                    <th>Anggaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posBiayas as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->nama_biaya }}</td>
                    <td>Rp {{ number_format($p->anggaran, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('pos_biayas.edit', $p->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('pos_biayas.destroy', $p->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center">Belum ada data pos biaya.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('pos_biayas.import') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="importModalLabel">Import Data Pos Biaya dari Excel</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
                <label for="file" class="form-label">Pilih File Excel (.xlsx, .xls, .csv)</label>
                <input class="form-control" type="file" id="file" name="file" required accept=".xlsx,.xls,.csv">
            </div>
            <div class="alert alert-info">
                <strong>Format Kolom Excel:</strong><br>
                nama_biaya | anggaran<br><br>
                <small>* Pastikan baris pertama adalah header.<br>* Jika kolom anggaran kosong, otomatis diatur menjadi 0.</small>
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
