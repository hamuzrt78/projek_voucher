<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BagianSeeder extends Seeder
{
    public function run(): void
    {
        $bagians = [
            ['nama_bagian' => 'IT', 'kode_bagian' => 'IT'],
            ['nama_bagian' => 'SEKRETARIAT', 'kode_bagian' => 'SEK'],
            ['nama_bagian' => 'OPERASIONAL', 'kode_bagian' => 'OPS'],
            ['nama_bagian' => 'SDM', 'kode_bagian' => 'SDM'],
            ['nama_bagian' => 'PEMASARAN', 'kode_bagian' => 'PMS'],
            ['nama_bagian' => 'LOGISTIK', 'kode_bagian' => 'LOG'],
            ['nama_bagian' => 'PRODUKSI', 'kode_bagian' => 'PRD'],
            ['nama_bagian' => 'KEUANGAN', 'kode_bagian' => 'KEU'],
            ['nama_bagian' => 'AKUNTANSI', 'kode_bagian' => 'AKT'],
        ];

        foreach ($bagians as $bagian) {
            \App\Models\Bagian::create($bagian);
        }
    }
}
