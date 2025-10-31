<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;

class DetailPesananController extends Controller
{
    public function index()
    {
        $detail = DetailPesanan::with(['pesanan', 'produk'])->get();
        return view('detail_pesanan.index', compact('detail'));
    }

    public function create()
    {
        $pesanan = Pesanan::all();
        $produk = Produk::all();
        return view('detail_pesanan.create', compact('pesanan', 'produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pesanan_id' => 'required|exists:pesanan,id',
            'produk_id' => 'required|exists:produk,id',
            'jumlah' => 'required|integer',
            'harga_satuan' => 'required|numeric',
            'subtotal' => 'nullable|numeric',
        ]);

        DetailPesanan::create($request->all());
        return redirect()->route('detail_pesanan.index')->with('success', 'Detail pesanan berhasil ditambahkan');
    }

    public function show(DetailPesanan $detail_pesanan)
    {
        return view('detail_pesanan.show', compact('detail_pesanan'));
    }

    public function edit(DetailPesanan $detail_pesanan)
    {
        $pesanan = Pesanan::all();
        $produk = Produk::all();
        return view('detail_pesanan.edit', compact('detail_pesanan', 'pesanan', 'produk'));
    }

    public function update(Request $request, DetailPesanan $detail_pesanan)
    {
        $request->validate([
            'pesanan_id' => 'required|exists:pesanan,id',
            'produk_id' => 'required|exists:produk,id',
            'jumlah' => 'required|integer',
            'harga_satuan' => 'required|numeric',
            'subtotal' => 'nullable|numeric',
        ]);

        $detail_pesanan->update($request->all());
        return redirect()->route('detail_pesanan.index')->with('success', 'Detail pesanan berhasil diperbarui');
    }

    public function destroy(DetailPesanan $detail_pesanan)
    {
        $detail_pesanan->delete();
        return redirect()->route('detail_pesanan.index')->with('success', 'Detail pesanan berhasil dihapus');
    }
}
