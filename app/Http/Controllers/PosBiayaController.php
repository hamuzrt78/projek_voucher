<?php

namespace App\Http\Controllers;

use App\Models\PosBiaya;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PosBiayasImport;

class PosBiayaController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        try {
            Excel::import(new PosBiayasImport, $request->file('file'));
            return redirect()->route('pos_biayas.index')->with('success', 'Data Pos Biaya berhasil diimport.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat import data: ' . $e->getMessage());
        }
    }

    public function index()
    {
        $posBiayas = PosBiaya::all();
        return view('pos_biayas.index', compact('posBiayas'));
    }

    public function create()
    {
        return view('pos_biayas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_biaya' => 'required|string|max:200',
            'anggaran'   => 'required|numeric|min:0',
        ]);

        PosBiaya::create([
            'nama_biaya' => $request->nama_biaya,
            'anggaran'   => $request->anggaran,
            'realisasi'  => 0,
            'sisa'       => $request->anggaran,
        ]);

        return redirect()->route('pos_biayas.index')->with('success', 'Pos Biaya berhasil ditambahkan.');
    }

    public function edit(PosBiaya $pos_biaya)
    {
        return view('pos_biayas.edit', compact('pos_biaya'));
    }

    public function update(Request $request, PosBiaya $pos_biaya)
    {
        $request->validate([
            'nama_biaya' => 'required|string|max:200',
            'anggaran'   => 'required|numeric|min:0',
        ]);

        // Hitung sisa baru = anggaran baru - realisasi berjalan
        $sisa_baru = $request->anggaran - $pos_biaya->realisasi;

        $pos_biaya->update([
            'nama_biaya' => $request->nama_biaya,
            'anggaran'   => $request->anggaran,
            'sisa'       => $sisa_baru,
        ]);

        return redirect()->route('pos_biayas.index')->with('success', 'Pos Biaya berhasil diupdate.');
    }

    public function destroy(PosBiaya $pos_biaya)
    {
        $pos_biaya->delete();
        return redirect()->route('pos_biayas.index')->with('success', 'Pos Biaya berhasil dihapus.');
    }
}
