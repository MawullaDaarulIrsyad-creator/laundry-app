<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
        <option value="">-- Pilih kategori --</option>
        @foreach ($kategoris as $k)
            <option value="{{ $k->id }}"
                {{ old('kategori_id', $layanan->kategori_id ?? '') == $k->id ? 'selected' : '' }}>
                {{ $k->nama }}
            </option>
        @endforeach
    </select>
    @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama Layanan</label>
    <input type="text" name="nama" value="{{ old('nama', $layanan->nama ?? '') }}"
           class="form-control @error('nama') is-invalid @enderror">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Harga per Kg (Rp)</label>
    <input type="number" name="harga_per_kg" value="{{ old('harga_per_kg', $layanan->harga_per_kg ?? '') }}"
           class="form-control @error('harga_per_kg') is-invalid @enderror">
    @error('harga_per_kg') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>