@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Layanan</h3>
    <form action="{{ route('layanan.store') }}" method="POST">
        @csrf
        @include('layanan._form')
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('layanan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection