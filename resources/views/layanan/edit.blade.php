@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Layanan</h3>
    <form action="{{ route('layanan.update', $layanan) }}" method="POST">
        @csrf
        @method('PUT')
        @include('layanan._form')
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('layanan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection