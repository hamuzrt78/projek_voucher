<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Models\PosBiaya;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('User')) {
            $totalVoucher = Voucher::where('user_id', $user->id)->count();
            $recentVouchers = Voucher::where('user_id', $user->id)->with('posBiaya')->latest()->take(5)->get();
        } elseif ($user->hasRole('Admin')) {
            $totalVoucher = Voucher::count();
            $recentVouchers = Voucher::with(['user', 'posBiaya'])->latest()->take(5)->get();
        } else {
            $totalVoucher = null; // Super Admin tidak perlu statistik voucher
            $recentVouchers = collect(); // Kosong
        }

        $totalPosBiaya = PosBiaya::count();

        return view('dashboard', compact('totalVoucher', 'totalPosBiaya', 'recentVouchers'));
    }
}
