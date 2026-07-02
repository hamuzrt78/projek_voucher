<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resi Transaksi</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            color: #000;
            margin: 0;
            padding: 0;
        }
        .page {
            margin: 55px 80px;
        }
    </style>
</head>
<body>
<div class="page">

    @php
        $logoPath = base_path('assets/logo pt2.jpg');
        $logoSrc  = file_exists($logoPath)
            ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath))
            : '';
    @endphp

    {{-- HEADER --}}
    <table width="100%" style="border-collapse:collapse; margin-bottom:4px;">
        <tr>
            <td style="vertical-align:middle;">
                @if($logoSrc)
                    <img src="{{ $logoSrc }}" style="height:55px; vertical-align:middle;" alt="ibp">
                @else
                    <span style="font-size:22pt; font-weight:bold; font-style:italic; color:#1a4f9f; vertical-align:middle;">ibp</span>
                @endif
                &nbsp;<strong style="font-size:12pt; vertical-align:middle;">PT. INTI BUMI PERKASA</strong>
            </td>
        </tr>
    </table>

    <p style="text-align:right; font-size:10pt; margin-top:0; margin-bottom:0;">
        {{ \Carbon\Carbon::parse($voucher->tanggal)->timezone('Asia/Jakarta')->format('j-M-y') }}
    </p>

    {{-- TITLE --}}
    <p style="font-size:14pt; font-weight:bold; margin-top:18px; margin-bottom:16px;">RESI TRANSAKSI</p>

    {{-- INFO --}}
    <table style="border-collapse:collapse; margin-bottom:10px;">
        <tr>
            <td style="font-size:10.5pt; width:95px; padding:2px 0; vertical-align:top;">NO NS</td>
            <td style="font-size:10.5pt; width:18px; padding:2px 0; vertical-align:top;">:</td>
            <td style="font-size:10.5pt; padding:2px 0; vertical-align:top;"><strong>{{ $voucher->nomor_surat }}</strong></td>
        </tr>
        <tr>
            <td style="font-size:10.5pt; width:95px; padding:2px 0; vertical-align:top;">TANGGAL</td>
            <td style="font-size:10.5pt; width:18px; padding:2px 0; vertical-align:top;">:</td>
            <td style="font-size:10.5pt; padding:2px 0; vertical-align:top;">{{ \Carbon\Carbon::parse($voucher->tanggal)->timezone('Asia/Jakarta')->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td style="font-size:10.5pt; width:95px; padding:2px 0; vertical-align:top;">NILAI</td>
            <td style="font-size:10.5pt; width:18px; padding:2px 0; vertical-align:top;">:</td>
            <td style="font-size:10.5pt; padding:2px 0; vertical-align:top;">
                {{ number_format($voucher->nilai, 0, ',', '.') }}<br>
                <em><strong>({{ $voucher->terbilang }})</strong></em>
            </td>
        </tr>
        <tr>
            <td style="font-size:10.5pt; width:95px; padding-top:14px; vertical-align:top;">KETERANGAN</td>
            <td style="font-size:10.5pt; width:18px; padding-top:14px; vertical-align:top;">:</td>
            <td style="font-size:10.5pt; padding-top:14px; vertical-align:top;">{{ $voucher->keterangan }}</td>
        </tr>
    </table>

    {{-- SIGNATURE SECTION --}}
    <table width="100%" style="border-collapse:collapse; margin-top:28px;">
        {{-- Row 1: Labels (centered in each half) --}}
        <tr>
            <td width="50%" style="font-size:10.5pt; text-align:center; padding-bottom:50px;">YANG MEMINTA</td>
            <td width="50%" style="font-size:10.5pt; text-align:center; padding-bottom:50px;">MENYETUJUI</td>
        </tr>
        {{-- Row 2: Name (only for YANG MEMINTA) --}}
        <tr>
            <td width="50%" style="font-size:9.5pt; font-weight:bold; text-align:center; padding-bottom:4px;">
                {{ $voucher->user->name ?? '' }}
            </td>
            <td width="50%" style="padding-bottom:4px;"></td>
        </tr>
        {{-- Row 3: Dotted lines (same height, centered) --}}
        <tr>
            <td width="50%" style="text-align:center; padding-bottom:5px;">
                <table style="border-collapse:collapse; width:170px; margin:0 auto;">
                    <tr><td style="border-bottom:1px dotted #555; height:1px; padding:0;"></td></tr>
                </table>
            </td>
            <td width="50%" style="text-align:center; padding-bottom:5px;">
                <table style="border-collapse:collapse; width:170px; margin:0 auto;">
                    <tr><td style="border-bottom:1px dotted #555; height:1px; padding:0;"></td></tr>
                </table>
            </td>
        </tr>
        {{-- Row 4: Timestamps (centered) --}}
        <tr>
            <td width="50%" style="font-size:9.5pt; text-align:center;">
                {{ \Carbon\Carbon::parse($voucher->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
            </td>
            <td width="50%" style="font-size:9.5pt; text-align:center;">
                @if($voucher->approved_at)
                    {{ \Carbon\Carbon::parse($voucher->approved_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }}
                @endif
            </td>
        </tr>
    </table>

    {{-- CENTER TIMESTAMP --}}
    <p style="text-align:center; font-size:10pt; margin-top:18px; margin-bottom:22px;">
        {{ \Carbon\Carbon::parse($voucher->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
    </p>

    {{-- CASH FLOW --}}
    <p style="font-weight:bold; font-size:10.5pt; margin-bottom:5px; margin-top:0;">CASH FLOW</p>
    <table width="100%" style="border-collapse:collapse; font-size:10pt;">
        <thead>
            <tr>
                <th style="border:1.5px solid #000; padding:4px 8px; text-align:center; font-weight:bold;">POS BIAYA</th>
                <th style="border:1.5px solid #000; padding:4px 8px; text-align:center; font-weight:bold;">RUJUKAN</th>
                <th style="border:1.5px solid #000; padding:4px 8px; text-align:center; font-weight:bold;">ALOKASI</th>
                <th style="border:1.5px solid #000; padding:4px 8px; text-align:center; font-weight:bold;">TARGET</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="border:1.5px solid #000; padding:3px 8px; text-align:center;">{{ $voucher->posBiaya->nama_biaya ?? '-' }}</td>
                <td style="border:1.5px solid #000; padding:3px 8px; text-align:center;"></td>
                <td style="border:1.5px solid #000; padding:3px 8px; text-align:center;">{{ number_format($voucher->nilai, 0, ',', '.') }}</td>
                <td style="border:1.5px solid #000; padding:3px 8px; text-align:center;"></td>
            </tr>
        </tbody>
    </table>

</div>
</body>
</html>
