```php
@extends('layouts.app')

@section('title', 'Tambah Peralatan')
@section('judul', 'Tambah Peralatan')

@section('content')

<h3>Form Tambah Peralatan</h3>

<form action="{{ route('equipments.store') }}" method="POST">
    @csrf

    @include('equipments._form')

    <button type="submit" class="btn btn-primary">
        Simpan
    </button>

    <a href="{{ route('equipments.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>

@endsection
```