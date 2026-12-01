@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label for="nama" class="form-label fw-semibold">Nama Tipe</label>
        <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $type->nama) }}" required>
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="kode" class="form-label fw-semibold">Kode</label>
        <input type="text" id="kode" name="kode" class="form-control @error('kode') is-invalid @enderror" value="{{ old('kode', $type->kode) }}" required>
        @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="durasi_bulan" class="form-label fw-semibold">Durasi Keanggotaan (bulan)</label>
        <input type="number" id="durasi_bulan" name="durasi_bulan" min="1" max="120" class="form-control @error('durasi_bulan') is-invalid @enderror" value="{{ old('durasi_bulan', $type->durasi_bulan) }}" required>
        @error('durasi_bulan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="maks_pinjam" class="form-label fw-semibold">Maksimal Pinjam (buku)</label>
        <input type="number" id="maks_pinjam" name="maks_pinjam" min="1" max="50" class="form-control @error('maks_pinjam') is-invalid @enderror" value="{{ old('maks_pinjam', $type->maks_pinjam) }}" required>
        @error('maks_pinjam')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="biaya" class="form-label fw-semibold">Biaya (Rp)</label>
        <input type="number" id="biaya" name="biaya" min="0" class="form-control @error('biaya') is-invalid @enderror" value="{{ old('biaya', $type->biaya ?? 0) }}" required>
        @error('biaya')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mt-4">
    <button type="submit" class="btn btn-gold px-4">Simpan</button>
    <a href="{{ route('membership-types.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
