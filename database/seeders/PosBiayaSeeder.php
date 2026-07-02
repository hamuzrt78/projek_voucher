<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PosBiaya;

class PosBiayaSeeder extends Seeder
{
    public function run(): void
    {
        $posBiayas = [
            ['nama_biaya' => 'Biaya Operasional Kantor', 'anggaran' => 150000000],
            ['nama_biaya' => 'Biaya Perjalanan Dinas', 'anggaran' => 50000000],
            ['nama_biaya' => 'Biaya Konsumsi', 'anggaran' => 25000000],
            ['nama_biaya' => 'Biaya Listrik & Air', 'anggaran' => 60000000],
            ['nama_biaya' => 'Biaya Internet & Telp', 'anggaran' => 30000000],
        ];

        foreach ($posBiayas as $pb) {
            PosBiaya::create($pb);
        }
    }
}
