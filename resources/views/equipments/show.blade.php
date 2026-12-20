```php
@extends('layouts.app')

@section('title', 'Detail Peralatan')
@section('judul', 'Detail Peralatan')

@section('content')

<h3>Detail Data Peralatan</h3>

<table>
    <tr>
        <th>Kode Peralatan</th>
        <td>{{ $equipment->code }}</td>
    </tr>
    <tr>
        <th>Nama Peralatan</th>
        <td>{{ $equipment->name }}</td>
    </tr>
    <tr>
        <th>Kategori</th>
        <td>{{ $equipment->category->name ?? '-' }}</td>
    </tr>
    <tr>
        <th>Merek</th>
        <td>{{ $equipment->brand ?? '-' }}</td>
    </tr>
    <tr>
        <th>Kondisi</th>
        <td>{{ ucfirst($equipment->condition) }}</td>
    </tr>
</table>

<br>

<a href="{{ route('equipments.index') }}" class="btn btn-secondary">
    Kembali
</a>

<a href="{{ route('equipments.edit', $equipment->id) }}" class="btn btn-warning">
    Edit
</a>

@endsection
```