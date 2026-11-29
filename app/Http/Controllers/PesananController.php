<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with(['pelanggan', 'layanan'])->latest()->paginate(10);
        return view('pesanan.index', compact('pesanans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $layanans = Layanan::orderBy('nama')->get();
        return view('pesanan.create', compact('pelanggans', 'layanans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id'  => 'required|exists:pelanggans,id',
            'layanan_id'    => 'required|exists:layanans,id',
            'berat'         => 'required|numeric|min:0.1|max:999',
            'status'        => 'required|in:diterima,diproses,selesai,diambil',
            'tanggal_masuk' => 'required|date',
        ]);

        $layanan = Layanan::findOrFail($data['layanan_id']);
        $data['total_harga'] = $data['berat'] * $layanan->harga_per_kg;

        Pesanan::create($data);

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil ditambahkan');
    }

    public function edit(Pesanan $pesanan)
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $layanans = Layanan::orderBy('nama')->get();
        return view('pesanan.edit', compact('pesanan', 'pelanggans', 'layanans'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'pelanggan_id'  => 'required|exists:pelanggans,id',
            'layanan_id'    => 'required|exists:layanans,id',
            'berat'         => 'required|numeric|min:0.1|max:999',
            'status'        => 'required|in:diterima,diproses,selesai,diambil',
            'tanggal_masuk' => 'required|date',
        ]);

        $layanan = Layanan::findOrFail($data['layanan_id']);
        $data['total_harga'] = $data['berat'] * $layanan->harga_per_kg;

        $pesanan->update($data);

        return redirect()->route('pesanan.index')->with('success', 'Pesanan diperbarui');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();

        return redirect()->route('pesanan.index')->with('success', 'Pesanan dihapus');
    }
}