<div class="mb-3">
    <label class="form-label">Pelanggan</label>
    <select name="pelanggan_id" class="form-select @error('pelanggan_id') is-invalid @enderror">
        <option value="">-- Pilih pelanggan --</option>
        @foreach ($pelanggans as $p)
            <option value="{{ $p->id }}"
                {{ old('pelanggan_id', $pesanan->pelanggan_id ?? '') == $p->id ? 'selected' : '' }}>
                {{ $p->nama }}
            </option>
        @endforeach
    </select>
    @error('pelanggan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Layanan</label>
    <select name="layanan_id" class="form-select @error('layanan_id') is-invalid @enderror">
        <option value="">-- Pilih layanan --</option>
        @foreach ($layanans as $l)
            <option value="{{ $l->id }}"
                {{ old('layanan_id', $pesanan->layanan_id ?? '') == $l->id ? 'selected' : '' }}>
                {{ $l->nama }} (Rp {{ number_format($l->harga_per_kg, 0, ',', '.') }}/kg)
            </option>
        @endforeach
    </select>
    @error('layanan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Berat (kg)</label>
    <input type="number" step="0.1" name="berat" value="{{ old('berat', $pesanan->berat ?? '') }}"
           class="form-control @error('berat') is-invalid @enderror">
    @error('berat') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select @error('status') is-invalid @enderror">
        @foreach (['diterima', 'diproses', 'selesai', 'diambil'] as $s)
            <option value="{{ $s }}"
                {{ old('status', $pesanan->status ?? 'diterima') == $s ? 'selected' : '' }}>
                {{ ucfirst($s) }}
            </option>
        @endforeach
    </select>
    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Tanggal Masuk</label>
    <input type="date" name="tanggal_masuk"
           value="{{ old('tanggal_masuk', isset($pesanan) ? $pesanan->tanggal_masuk->format('Y-m-d') : date('Y-m-d')) }}"
           class="form-control @error('tanggal_masuk') is-invalid @enderror">
    @error('tanggal_masuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>