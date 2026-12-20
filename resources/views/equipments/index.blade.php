
@extends('layouts.app')

@section('title', 'Daftar Peralatan')
@section('judul', 'Daftar Peralatan')

@section('content')

<h3>Data Inventaris Peralatan</h3>

<p>
    <a href="{{ route('equipments.create') }}" class="btn btn-primary">
        + Tambah Peralatan
    </a>
</p>

<form action="{{ route('equipments.index') }}" method="GET">
    <div class="form-group">
        <label for="search">Cari Peralatan</label>
        <input
            type="text"
            id="search"
            name="search"
            placeholder="Cari kode, nama, atau merek..."
            value="{{ request('search') }}"
        >
    </div>

    <div class="form-group">
        <label for="category_id">Kategori</label>
        <select name="category_id" id="category_id">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="condition">Kondisi</label>
        <select name="condition" id="condition">
            <option value="">Semua Kondisi</option>
            <option value="baik" {{ request('condition') == 'baik' ? 'selected' : '' }}>Baik</option>
            <option value="perlu servis" {{ request('condition') == 'perlu servis' ? 'selected' : '' }}>Perlu Servis</option>
            <option value="rusak" {{ request('condition') == 'rusak' ? 'selected' : '' }}>Rusak</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Cari / Filter</button>
    <a href="{{ route('equipments.index') }}" class="btn btn-secondary">Reset</a>
</form>

<hr>

<p>Jumlah data: <strong>{{ $equipments->total() }}</strong></p>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Kode</th>
            <th>Nama Peralatan</th>
            <th>Kategori</th>
            <th>Merek</th>
            <th>Kondisi</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($equipments as $index => $equipment)
            <tr>
                <td>{{ $equipments->firstItem() + $index }}</td>
                <td>{{ $equipment->code }}</td>
                <td>{{ $equipment->name }}</td>
                <td>{{ $equipment->category->name ?? '-' }}</td>
                <td>{{ $equipment->brand ?? '-' }}</td>
                <td>
                    @if ($equipment->condition == 'baik')
                        <span class="badge badge-baik">Baik</span>
                    @elseif ($equipment->condition == 'perlu servis')
                        <span class="badge badge-ringan">Perlu Servis</span>
                    @else
                        <span class="badge badge-berat">Rusak</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('equipments.show', $equipment->id) }}" class="btn btn-info">Detail</a>
                    <a href="{{ route('equipments.edit', $equipment->id) }}" class="btn btn-warning">Edit</a>

                    <form action="{{ route('equipments.destroy', $equipment->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Yakin ingin menghapus peralatan ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align:center;">
                    Data peralatan tidak ditemukan.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top:20px;">
    {{ $equipments->links() }}
</div>

@endsection
