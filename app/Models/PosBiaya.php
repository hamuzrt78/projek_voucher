<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PosBiaya extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_biaya',
        'anggaran',
        'realisasi',
        'sisa'
    ];

    public function vouchers()
    {
        return $this->hasMany(Voucher::class);
    }
}
