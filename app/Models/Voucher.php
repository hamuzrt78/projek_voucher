<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'nomor_surat', 'user_id', 'bagian_id', 'pos_biaya_id',
        'tanggal', 'nilai', 'terbilang', 'keterangan', 'status', 'approved_by', 'approved_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bagian()
    {
        return $this->belongsTo(Bagian::class);
    }

    public function posBiaya()
    {
        return $this->belongsTo(PosBiaya::class);
    }

    public function approvalLogs()
    {
        return $this->hasMany(ApprovalLog::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
