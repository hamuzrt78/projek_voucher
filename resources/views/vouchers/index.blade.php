@extends('layouts.admin')
@section('title', 'Data Pengajuan Voucher')
@section('page-title', 'Data Pengajuan Voucher')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Pengajuan</h3>
        @role('User')
        <div class="card-tools">
            <a href="{{ route('vouchers.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Buat Pengajuan
            </a>
        </div>
        @endrole
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>NO NS</th>
                    <th>Tanggal</th>
                    <th>Bagian</th>
                    <th>Pos Biaya</th>
                    <th>Nilai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vouchers as $v)
                <tr>
                    <td>{{ $v->nomor_surat }}</td>
                    <td>{{ \Carbon\Carbon::parse($v->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $v->bagian->nama_bagian ?? '-' }}</td>
                    <td>{{ $v->posBiaya->nama_biaya ?? '-' }}</td>
                    <td>Rp {{ number_format($v->nilai, 0, ',', '.') }}</td>
                    <td>
                        @role('User')
                            @if($v->user_id == auth()->id())
                                <a href="{{ route('vouchers.edit', $v->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            @endif
                        @endrole
                        
                        <a href="{{ route('vouchers.pdf', $v->id) }}" target="_blank" class="btn btn-primary btn-sm" title="Download PDF">
                            <i class="bi bi-file-earmark-pdf"></i> PDF
                        </a>
                        
                        @role('Admin|Super Admin')
                            <form action="{{ route('vouchers.destroy', $v->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endrole
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">Belum ada pengajuan voucher.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
