@extends('layouts.admin')
@section('title', 'Tambah Pos Biaya')
@section('page-title', 'Tambah Pos Biaya')

@section('content')
<div class="card card-primary col-md-6">
    <div class="card-header"><h3 class="card-title">Form Pos Biaya</h3></div>
    <form action="{{ route('pos_biayas.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Nama Biaya</label>
                <input type="text" name="nama_biaya" class="form-control" value="{{ old('nama_biaya') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Anggaran (Rp)</label>
                <input type="text" id="anggaran_view" class="form-control" value="{{ old('anggaran') }}" required placeholder="Contoh: 1.000.000">
                <input type="hidden" name="anggaran" id="anggaran_hidden" value="{{ old('anggaran') }}">
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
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
            let number_string = angka.replace(/[^,\d]/g, '').toString(),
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

        // Format initially if there is a value (e.g., from old input)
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
