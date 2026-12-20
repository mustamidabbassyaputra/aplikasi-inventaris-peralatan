```php
@extends('layouts.app')

@section('title', 'Edit Peralatan')
@section('judul', 'Edit Peralatan')

@section('content')

<h3>Form Edit Peralatan</h3>

<form action="{{ route('equipments.update', $equipment->id) }}" method="POST">
    @csrf
    @method('PUT')

    @include('equipments._form')

    <button type="submit" class="btn btn-primary">
        Update
    </button>

    <a href="{{ route('equipments.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>

@endsection
```