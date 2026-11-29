@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Pesanan</h3>
    <form action="{{ route('pesanan.update', $pesanan) }}" method="POST">
        @csrf
        @method('PUT')
        @include('pesanan._form')
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection