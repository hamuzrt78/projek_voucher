@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- STATS ROW --}}
<div class="row mb-4">
    
    {{-- Total Voucher Widget --}}
    @hasanyrole('User|Admin')
    <div class="col-md-6 col-lg-4">
        <a href="{{ route('vouchers.index') }}" class="text-decoration-none">
            <div class="stat-widget">
                <div class="stat-icon" style="background-color: #e0e7ff; color: #4338ca;">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="stat-info">
                    <h5>Total Voucher</h5>
                    <h2>{{ $totalVoucher ?? 0 }}</h2>
                </div>
            </div>
        </a>
    </div>
    @endhasanyrole

    {{-- Total Pos Biaya Widget --}}
    @hasanyrole('Admin|Super Admin')
    <div class="col-md-6 col-lg-4">
        <a href="{{ route('pos_biayas.index') }}" class="text-decoration-none">
            <div class="stat-widget">
                <div class="stat-icon" style="background-color: #dcfce7; color: #15803d;">
                    <i class="bi bi-tags"></i>
                </div>
                <div class="stat-info">
                    <h5>Total Pos Biaya</h5>
                    <h2>{{ $totalPosBiaya ?? 0 }}</h2>
                </div>
            </div>
        </a>
    </div>
    @endhasanyrole
</div>

{{-- MAIN CONTENT ROW --}}
<div class="row">
    
    {{-- Left Column: Placeholder for Chart --}}
    <div class="col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-header border-0 bg-transparent pt-4 pb-0">
                <h5 class="card-title mb-0">Aktivitas Pengajuan (7 Hari Terakhir)</h5>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center" style="min-height: 300px;">
                <div class="text-center text-muted">
                    <i class="bi bi-bar-chart" style="font-size: 4rem; opacity: 0.2;"></i>
                    <p class="mt-2">Grafik aktivitas akan tampil di sini</p>
                </div>
                <!-- In a real app, you would include Chart.js or similar here -->
            </div>
        </div>
    </div>

    {{-- Right Column: Recent Activity (like Peringatan Stok in reference) --}}
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header border-0 bg-transparent pt-4 pb-2 flex justify-between items-center">
                <h5 class="card-title mb-0">Pengajuan Terbaru</h5>
                @if(isset($recentVouchers) && $recentVouchers->count() > 0)
                    <span class="badge rounded-pill bg-danger-subtle text-danger float-end">{{ $recentVouchers->count() }} Item</span>
                @endif
            </div>
            <div class="card-body pt-2">
                @if(isset($recentVouchers) && $recentVouchers->count() > 0)
                    @foreach($recentVouchers as $voucher)
                        <div class="p-3 mb-3 rounded" style="background-color: #fef2f2; border: 1px solid #fee2e2;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="mb-0 fw-bold" style="color: #991b1b; font-size:0.95rem;">{{ $voucher->nomor_surat }}</h6>
                                <span class="fw-bold" style="color: #dc2626;">Rp {{ number_format($voucher->nilai, 0, ',', '.') }}</span>
                            </div>
                            <div class="text-muted small">
                                {{ $voucher->posBiaya->nama_biaya ?? 'Tanpa Pos' }}<br>
                                {{ \Carbon\Carbon::parse($voucher->created_at)->diffForHumans() }}
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 opacity-50"></i>
                        <p class="mt-2 mb-0">Belum ada pengajuan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
