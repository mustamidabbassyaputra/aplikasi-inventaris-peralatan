```php
<div class="form-group">
    <label for="category_id">Kategori</label>
    <select name="category_id" id="category_id" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach ($categories ?? \App\Models\Category::orderBy('name')->get() as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id', $equipment->category_id ?? '') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div style="color:red">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="code">Kode Peralatan</label>
    <input type="text" name="code" id="code"
        value="{{ old('code', $equipment->code ?? '') }}" required>
    @error('code')
        <div style="color:red">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="name">Nama Peralatan</label>
    <input type="text" name="name" id="name"
        value="{{ old('name', $equipment->name ?? '') }}" required>
    @error('name')
        <div style="color:red">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="brand">Merek</label>
    <input type="text" name="brand" id="brand"
        value="{{ old('brand', $equipment->brand ?? '') }}">
    @error('brand')
        <div style="color:red">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="condition">Kondisi</label>
    <select name="condition" id="condition" required>
        <option value="">-- Pilih Kondisi --</option>
        <option value="baik" {{ old('condition', $equipment->condition ?? '') == 'baik' ? 'selected' : '' }}>Baik</option>
        <option value="perlu servis" {{ old('condition', $equipment->condition ?? '') == 'perlu servis' ? 'selected' : '' }}>Perlu Servis</option>
        <option value="rusak" {{ old('condition', $equipment->condition ?? '') == 'rusak' ? 'selected' : '' }}>Rusak</option>
    </select>
    @error('condition')
        <div style="color:red">{{ $message }}</div>
    @enderror
</div>
```