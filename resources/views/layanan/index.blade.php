@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Layanan</h3>
        <a href="{{ route('layanan.create') }}" class="btn btn-primary">Tambah Layanan</a>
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
                <th>Kategori</th>
                <th>Nama Layanan</th>
                <th>Harga per Kg</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($layanans as $l)
                <tr>
                    <td>{{ $layanans->firstItem() + $loop->index }}</td>
                    <td>{{ $l->kategori->nama }}</td>
                    <td>{{ $l->nama }}</td>
                    <td>Rp {{ number_format($l->harga_per_kg, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('layanan.edit', $l) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('layanan.destroy', $l) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus layanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Belum ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $layanans->links() }}
</div>
@endsection