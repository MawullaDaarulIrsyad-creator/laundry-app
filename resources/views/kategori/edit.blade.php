@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Kategori</h3>
    <form action="{{ route('kategori.update', $kategori) }}" method="POST">
        @csrf
        @method('PUT')
        @include('kategori._form')
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection