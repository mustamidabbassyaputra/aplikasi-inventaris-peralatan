```php
@extends('layouts.app')

@section('title', 'Daftar Kategori')
@section('judul', 'Daftar Kategori')

@section('content')

<h3>Daftar Kategori Peralatan</h3>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th>Jumlah Peralatan</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($categories as $index => $category)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description ?? '-' }}</td>
                <td>{{ $category->equipments_count }}</td>
                <td>
                    <form action="{{ route('categories.destroy', $category->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Belum ada kategori.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
```