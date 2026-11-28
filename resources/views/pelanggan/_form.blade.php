<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" value="{{ old('nama', $pelanggan->nama ?? '') }}"
           class="form-control @error('nama') is-invalid @enderror">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">No HP</label>
    <input type="text" name="no_hp" value="{{ old('no_hp', $pelanggan->no_hp ?? '') }}"
           class="form-control @error('no_hp') is-invalid @enderror">
    @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Alamat</label>
    <input type="text" name="alamat" value="{{ old('alamat', $pelanggan->alamat ?? '') }}"
           class="form-control @error('alamat') is-invalid @enderror">
    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>