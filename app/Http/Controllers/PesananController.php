<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with('pelanggan')->get();
        return view('pesanan.index', compact('pesanan'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::all();
        return view('pesanan.create', compact('pelanggan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_pesanan' => 'required|date',
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'total_harga' => 'required|numeric',
            'status' => 'required|in:diproses,selesai',
        ]);

        Pesanan::create($request->all());
        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil ditambahkan');
    }

    public function show(Pesanan $pesanan)
    {
        return view('pesanan.show', compact('pesanan'));
    }

    public function edit(Pesanan $pesanan)
    {
        $pelanggan = Pelanggan::all();
        return view('pesanan.edit', compact('pesanan', 'pelanggan'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'tanggal_pesanan' => 'required|date',
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'total_harga' => 'required|numeric',
            'status' => 'required|in:diproses,selesai',
        ]);

        $pesanan->update($request->all());
        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil diperbarui');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();
        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus');
    }
}
