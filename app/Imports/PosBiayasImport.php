<?php

namespace App\Imports;

use App\Models\PosBiaya;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class PosBiayasImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    public function model(array $row)
    {
        // Skip jika nama biaya kosong
        if (empty($row['nama_biaya'])) {
            return null;
        }

        // Cek apakah Pos Biaya dengan nama yang sama sudah ada
        $existing = PosBiaya::where('nama_biaya', $row['nama_biaya'])->first();
        if ($existing) {
            // Opsional: update anggaran jika sudah ada
            $existing->update([
                'anggaran' => $row['anggaran'] ?? 0,
            ]);
            return null;
        }

        return new PosBiaya([
            'nama_biaya' => $row['nama_biaya'],
            'anggaran'   => $row['anggaran'] ?? 0,
        ]);
    }
}
