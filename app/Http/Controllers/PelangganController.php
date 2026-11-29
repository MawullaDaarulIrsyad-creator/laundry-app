<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    
    public function index()
    {
    $pelanggans = Pelanggan::latest()->paginate(10);
    return view('pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
    return view('pelanggan.create');
    }

    public function store(Request $request)
    {
    $data = $request->validate([
        'nama'   => 'required|string|max:100',
        'no_hp'  => 'required|numeric|digits_between:10,13|unique:pelanggans,no_hp',
        'alamat' => 'required|string|max:255',
    ]);

    Pelanggan::create($data);

    return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan');
    }

    public function edit(Pelanggan $pelanggan)
    {
    return view('pelanggan.edit', compact('pelanggan'));    
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
    $data = $request->validate([
        'nama'   => 'required|string|max:100',
        'no_hp'  => 'required|numeric|digits_between:10,13|unique:pelanggans,no_hp,' . $pelanggan->id,
        'alamat' => 'required|string|max:255',
    ]);

    $pelanggan->update($data);

    return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan diperbarui');
    }
    public function destroy(Pelanggan $pelanggan)
    {
    if ($pelanggan->pesanans()->exists()) {
        return redirect()->route('pelanggan.index')
            ->with('error', 'Pelanggan masih punya pesanan, tidak bisa dihapus');
    }

    $pelanggan->delete();

    return redirect()->route('pelanggan.index')->with('success', 'Pelanggan dihapus');
    }
}   