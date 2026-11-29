@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Pesanan</h3>
        <a href="{{ route('pesanan.create') }}" class="btn btn-primary">Tambah Pesanan</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Berat</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pesanans as $p)
                <tr>
                    <td>{{ $pesanans->firstItem() + $loop->index }}</td>
                    <td>{{ $p->pelanggan->nama }}</td>
                    <td>{{ $p->layanan->nama }}</td>
                    <td>{{ $p->berat }} kg</td>
                    <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                    <td><span class="badge bg-secondary">{{ ucfirst($p->status) }}</span></td>
                    <td>{{ $p->tanggal_masuk->format('d-m-Y') }}</td>
                    <td>
                        <a href="{{ route('pesanan.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('pesanan.destroy', $p) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus pesanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center">Belum ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $pesanans->links() }}
</div>
@endsection