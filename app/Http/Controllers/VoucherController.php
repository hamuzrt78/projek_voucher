<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Models\Bagian;
use App\Models\PosBiaya;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class VoucherController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Voucher::with(['user', 'bagian', 'posBiaya']);
        
        // User hanya melihat voucher miliknya sendiri
        if ($user->hasRole('User')) {
            $query->where('user_id', $user->id);
        }
        
        $vouchers = $query->latest()->get();
        return view('vouchers.index', compact('vouchers'));
    }

    public function riwayat()
    {
        $vouchers = Voucher::with(['user', 'bagian', 'posBiaya'])->latest()->get();
        return view('vouchers.riwayat', compact('vouchers'));
    }

    public function create()
    {
        $bagians = Bagian::all();
        $posBiayas = PosBiaya::all();
        return view('vouchers.create', compact('bagians', 'posBiayas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'pos_biaya_id' => 'required|exists:pos_biayas,id',
            'keterangan' => 'required|string',
        ]);

        $user = Auth::user();
        $bagian = $user->bagian;
        $posBiaya = PosBiaya::findOrFail($request->pos_biaya_id);
        $nilai = $posBiaya->anggaran;
        
        // Generate Nomor Surat: KODEBAGIAN-NS-XXXXXX-DDMMYYYY
        $count = Voucher::where('bagian_id', $bagian->id)->count() + 1;
        $nomor_surat = sprintf("%s-NS-%06d-%s", $bagian->kode_bagian, $count, date('dmY', strtotime($request->tanggal)));

        // Fungsi Terbilang Sederhana
        $terbilang = $this->terbilang($nilai) . " Rupiah";

        Voucher::create([
            'nomor_surat' => $nomor_surat,
            'user_id' => $user->id,
            'bagian_id' => $bagian->id,
            'pos_biaya_id' => $request->pos_biaya_id,
            'tanggal' => $request->tanggal,
            'nilai' => $nilai,
            'terbilang' => ucwords($terbilang),
            'keterangan' => $request->keterangan,
            'status' => 'Approved',
            'approved_at' => now(), // Automatically approved
        ]);

        return redirect()->route('vouchers.index')->with('success', 'Voucher berhasil dibuat dan siap diunduh.');
    }

    public function edit(Voucher $voucher)
    {
        $bagians = Bagian::all();
        $posBiayas = PosBiaya::all();
        return view('vouchers.edit', compact('voucher', 'bagians', 'posBiayas'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'pos_biaya_id' => 'required|exists:pos_biayas,id',
            'keterangan' => 'required|string',
        ]);

        $user = Auth::user();
        $posBiaya = PosBiaya::findOrFail($request->pos_biaya_id);
        $nilai = $posBiaya->anggaran;

        $terbilang = $this->terbilang($nilai) . " Rupiah";

        $voucher->update([
            'bagian_id' => $user->bagian_id,
            'pos_biaya_id' => $request->pos_biaya_id,
            'tanggal' => $request->tanggal,
            'nilai' => $nilai,
            'terbilang' => ucwords($terbilang),
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('vouchers.index')->with('success', 'Voucher berhasil diupdate.');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return redirect()->route('vouchers.index')->with('success', 'Voucher berhasil dihapus.');
    }

    public function exportPdf(Voucher $voucher)
    {
        $voucher->load(['user', 'bagian', 'posBiaya', 'approvedBy']);
        
        $pdf = Pdf::loadView('vouchers.pdf', compact('voucher'))
            ->setPaper('a4', 'portrait');
        return $pdf->stream('Voucher_'.$voucher->nomor_surat.'.pdf');
    }

    private function terbilang($x) {
        $angka = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"];
        if ($x < 12)
            return " " . $angka[(int)$x];
        elseif ($x < 20)
            return $this->terbilang($x - 10) . " belas";
        elseif ($x < 100)
            return $this->terbilang($x / 10) . " puluh" . $this->terbilang($x % 10);
        elseif ($x < 200)
            return " seratus" . $this->terbilang($x - 100);
        elseif ($x < 1000)
            return $this->terbilang($x / 100) . " ratus" . $this->terbilang($x % 100);
        elseif ($x < 2000)
            return " seribu" . $this->terbilang($x - 1000);
        elseif ($x < 1000000)
            return $this->terbilang($x / 1000) . " ribu" . $this->terbilang($x % 1000);
        elseif ($x < 1000000000)
            return $this->terbilang($x / 1000000) . " juta" . $this->terbilang($x % 1000000);
        return "";
    }
}
