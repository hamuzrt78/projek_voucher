@extends('layouts.admin')
@section('title', 'Form Pengajuan Voucher')
@section('page-title', 'Form Pengajuan Voucher')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<div class="card card-primary">
    <div class="card-header bg-primary text-white"><h3 class="card-title mb-0">Form Isian</h3></div>
    <form action="{{ route('vouchers.store') }}" method="POST">
        @csrf
        <div class="card-body">
            
            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Bagian</label>
                <input type="text" class="form-control" value="{{ auth()->user()->bagian->nama_bagian ?? '-' }} ({{ auth()->user()->bagian->kode_bagian ?? '-' }})" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Pos Biaya / Anggaran</label>
                <select name="pos_biaya_id" id="pos_biaya_id" class="form-select select2" required>
                    <option value="">Pilih Pos Biaya...</option>
                    @foreach($posBiayas as $p)
                    <option value="{{ $p->id }}" data-anggaran="{{ $p->anggaran }}" {{ old('pos_biaya_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama_biaya }} (Rp {{ number_format($p->anggaran, 0, ',', '.') }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nilai Pengajuan (Rp)</label>
                <input type="text" id="nilai_pengajuan" class="form-control" placeholder="Contoh: 500000" disabled>
                <small class="text-muted">Nilai akan otomatis terisi berdasarkan Pos Biaya yang dipilih.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan / Rujukan</label>
                <textarea name="keterangan" class="form-control" rows="3" required>{{ old('keterangan') }}</textarea>
            </div>
        </div>
        <div class="card-footer bg-white">
            <button type="submit" class="btn btn-primary">Submit Pengajuan</button>
            <a href="{{ route('vouchers.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });

        $('#pos_biaya_id').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var anggaran = selectedOption.data('anggaran');
            if (anggaran !== undefined) {
                // format as number with separator
                var formatted = new Intl.NumberFormat('id-ID').format(anggaran);
                $('#nilai_pengajuan').val(formatted);
            } else {
                $('#nilai_pengajuan').val('');
            }
        });

        // Trigger change on load if an option is already selected (e.g. on validation error)
        $('#pos_biaya_id').trigger('change');
    });
</script>
@endsection
