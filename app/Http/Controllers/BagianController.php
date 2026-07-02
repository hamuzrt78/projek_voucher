<?php

namespace App\Http\Controllers;

use App\Models\Bagian;
use Illuminate\Http\Request;

class BagianController extends Controller
{
    public function index()
    {
        $bagians = Bagian::all();
        return view('bagians.index', compact('bagians'));
    }

    public function create()
    {
        return view('bagians.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bagian' => 'required|string|max:100',
            'kode_bagian' => 'required|string|max:20|unique:bagians',
        ]);

        Bagian::create($request->only('nama_bagian', 'kode_bagian'));

        return redirect()->route('bagians.index')->with('success', 'Bagian berhasil ditambahkan.');
    }

    public function edit(Bagian $bagian)
    {
        return view('bagians.edit', compact('bagian'));
    }

    public function update(Request $request, Bagian $bagian)
    {
        $request->validate([
            'nama_bagian' => 'required|string|max:100',
            'kode_bagian' => 'required|string|max:20|unique:bagians,kode_bagian,' . $bagian->id,
        ]);

        $bagian->update($request->only('nama_bagian', 'kode_bagian'));

        return redirect()->route('bagians.index')->with('success', 'Bagian berhasil diupdate.');
    }

    public function destroy(Bagian $bagian)
    {
        $bagian->delete();
        return redirect()->route('bagians.index')->with('success', 'Bagian berhasil dihapus.');
    }
}
