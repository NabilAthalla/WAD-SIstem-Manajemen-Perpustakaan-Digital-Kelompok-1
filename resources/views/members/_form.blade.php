@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $member->nama) }}" required>
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label fw-semibold">Email</label>
        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $member->email) }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="no_telepon" class="form-label fw-semibold">Nomor Telepon</label>
        <input type="text" id="no_telepon" name="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror" value="{{ old('no_telepon', $member->no_telepon) }}">
        @error('no_telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="tanggal_lahir" class="form-label fw-semibold">Tanggal Lahir</label>
        <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir', $member->tanggal_lahir?->format('Y-m-d')) }}">
        @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
            <option value="">-- Pilih --</option>
            <option value="L" @selected(old('jenis_kelamin', $member->jenis_kelamin) === 'L')>Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $member->jenis_kelamin) === 'P')>Perempuan</option>
        </select>
        @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="membership_type_id" class="form-label fw-semibold">Tipe Keanggotaan</label>
        <select id="membership_type_id" name="membership_type_id" class="form-select @error('membership_type_id') is-invalid @enderror" required>
            <option value="">-- Pilih --</option>
            @foreach ($types as $type)
                <option value="{{ $type->id }}" @selected((string) old('membership_type_id', $member->membership_type_id) === (string) $type->id)>
                    {{ $type->nama }} ({{ $type->durasi_bulan }} bulan)
                </option>
            @endforeach
        </select>
        @error('membership_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="tanggal_daftar" class="form-label fw-semibold">Tanggal Daftar</label>
        <input type="date" id="tanggal_daftar" name="tanggal_daftar" class="form-control @error('tanggal_daftar') is-invalid @enderror" value="{{ old('tanggal_daftar', $member->tanggal_daftar?->format('Y-m-d')) }}" required>
        @error('tanggal_daftar')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="status" class="form-label fw-semibold">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="aktif" @selected(old('status', $member->status) === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $member->status) === 'nonaktif')>Nonaktif</option>
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="alamat" class="form-label fw-semibold">Alamat</label>
        <textarea id="alamat" name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $member->alamat) }}</textarea>
        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<p class="text-muted small mt-3">Nomor kartu dan masa berlaku dibuat otomatis oleh sistem.</p>

<button type="submit" class="btn btn-gold px-4">Simpan</button>
<a href="{{ route('members.index') }}" class="btn btn-outline-secondary">Batal</a>
