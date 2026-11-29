@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Pesanan</h3>
    <form action="{{ route('pesanan.store') }}" method="POST">
        @csrf
        @include('pesanan._form')
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection