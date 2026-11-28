<div class="mb-3">
    <label class="form-label">Nama Kategori</label>
    <input type="text" name="nama" value="{{ old('nama', $kategori->nama ?? '') }}"
           class="form-control @error('nama') is-invalid @enderror">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>