@extends('layouts.admin')
@section('title', 'Edit Pos Biaya')
@section('page-title', 'Edit Pos Biaya')

@section('content')
<div class="card card-warning col-md-6">
    <div class="card-header"><h3 class="card-title">Form Edit Pos Biaya</h3></div>
    <form action="{{ route('pos_biayas.update', $pos_biaya->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Nama Biaya</label>
                <input type="text" name="nama_biaya" class="form-control" value="{{ old('nama_biaya', $pos_biaya->nama_biaya) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Anggaran (Rp)</label>
                <input type="text" id="anggaran_view" class="form-control" value="{{ old('anggaran', $pos_biaya->anggaran) }}" required placeholder="Contoh: 1.000.000">
                <input type="hidden" name="anggaran" id="anggaran_hidden" value="{{ old('anggaran', $pos_biaya->anggaran) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Realisasi saat ini: <strong>Rp {{ number_format($pos_biaya->realisasi, 0, ',', '.') }}</strong></label>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-warning">Update</button>
            <a href="{{ route('pos_biayas.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const anggaranView = document.getElementById('anggaran_view');
        const anggaranHidden = document.getElementById('anggaran_hidden');

        function formatRupiah(angka) {
            let number_string = angka.toString().replace(/[^,\d]/g, ''),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            return rupiah;
        }

        // Format initially if there is a value
        if (anggaranView.value) {
            anggaranView.value = formatRupiah(anggaranView.value);
        }

        anggaranView.addEventListener('input', function(e) {
            let rawValue = this.value.replace(/\./g, '');
            this.value = formatRupiah(rawValue);
            anggaranHidden.value = rawValue;
        });
    });
</script>
@endsection
