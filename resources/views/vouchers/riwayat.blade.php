@extends('layouts.admin')
@section('title', 'Riwayat Pengajuan Voucher')
@section('page-title', 'Riwayat Pengajuan Voucher')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Semua Pengajuan Voucher</h3>
        <div class="card-tools">
            <span class="badge text-bg-primary">{{ $vouchers->count() }} Total</span>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NO NS</th>
                    <th>Tanggal</th>
                    <th>Pengaju</th>
                    <th>Bagian</th>
                    <th>Pos Biaya</th>
                    <th>Nilai (Rp)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vouchers as $i => $v)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $v->nomor_surat }}</td>
                    <td>{{ \Carbon\Carbon::parse($v->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $v->user->name ?? '-' }}</td>
                    <td>{{ $v->bagian->nama_bagian ?? '-' }}</td>
                    <td>{{ $v->posBiaya->nama_biaya ?? '-' }}</td>
                    <td>Rp {{ number_format($v->nilai, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('vouchers.pdf', $v->id) }}" target="_blank" class="btn btn-primary btn-sm" title="Download PDF">
                            <i class="bi bi-file-earmark-pdf"></i> PDF
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4">Belum ada pengajuan voucher.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
