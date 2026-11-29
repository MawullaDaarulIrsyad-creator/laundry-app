<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::with('kategori')->latest()->paginate(10);
        return view('layanan.index', compact('layanans'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('layanan.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_id'  => 'required|exists:kategoris,id',
            'nama'         => 'required|string|max:100',
            'harga_per_kg' => 'required|integer|min:0',
        ]);

        Layanan::create($data);

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil ditambahkan');
    }

    public function edit(Layanan $layanan)
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('layanan.edit', compact('layanan', 'kategoris'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $data = $request->validate([
            'kategori_id'  => 'required|exists:kategoris,id',
            'nama'         => 'required|string|max:100',
            'harga_per_kg' => 'required|integer|min:0',
        ]);

        $layanan->update($data);

        return redirect()->route('layanan.index')->with('success', 'Layanan diperbarui');
    }

    public function destroy(Layanan $layanan)
{
    if ($layanan->pesanans()->exists()) {
        return redirect()->route('layanan.index')
            ->with('error', 'Layanan masih dipakai pesanan, tidak bisa dihapus');
    }

    $layanan->delete();

    return redirect()->route('layanan.index')->with('success', 'Layanan dihapus');
}
}