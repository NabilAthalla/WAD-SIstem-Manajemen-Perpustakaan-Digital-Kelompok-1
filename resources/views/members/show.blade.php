@extends('layouts.app')

@section('title', 'Detail Anggota - LiteraHub')

@section('content')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 page-header">
    <div>
        <div class="crumb">Modul B · Anggota & Kartu</div>
        <h2>Detail Anggota</h2>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('members.card', $member) }}" class="btn btn-gold" target="_blank"><i class="bi bi-person-vcard me-1"></i> Cetak ID Card</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('members.edit', $member) }}" class="btn btn-outline-success"><i class="bi bi-pencil-square me-1"></i> Edit</a>
        @endif
        <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="card card-custom p-4">
    <dl class="row mb-0">
        <dt class="col-sm-3">Nomor Kartu</dt><dd class="col-sm-9">{{ $member->nomor_kartu }}</dd>
        <dt class="col-sm-3">Nama</dt><dd class="col-sm-9">{{ $member->nama }}</dd>
        <dt class="col-sm-3">Email</dt><dd class="col-sm-9">{{ $member->email }}</dd>
        <dt class="col-sm-3">Nomor Telepon</dt><dd class="col-sm-9">{{ $member->no_telepon ?: '-' }}</dd>
        <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9">{{ $member->alamat ?: '-' }}</dd>
        <dt class="col-sm-3">Tanggal Lahir</dt><dd class="col-sm-9">{{ $member->tanggal_lahir?->format('d/m/Y') ?? '-' }}</dd>
        <dt class="col-sm-3">Jenis Kelamin</dt><dd class="col-sm-9">{{ $member->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
        <dt class="col-sm-3">Tipe Keanggotaan</dt><dd class="col-sm-9">{{ $member->membershipType->nama ?? '-' }}</dd>
        <dt class="col-sm-3">Maks. Pinjam</dt><dd class="col-sm-9">{{ $member->membershipType->maks_pinjam ?? '-' }} buku</dd>
        <dt class="col-sm-3">Tanggal Daftar</dt><dd class="col-sm-9">{{ $member->tanggal_daftar?->format('d/m/Y') }}</dd>
        <dt class="col-sm-3">Berlaku s.d.</dt>
        <dd class="col-sm-9">
            {{ $member->tanggal_berlaku?->format('d/m/Y') }}
            @if ($member->isExpired())
                <span class="badge bg-danger">Kedaluwarsa</span>
            @endif
        </dd>
        <dt class="col-sm-3">Status</dt>
        <dd class="col-sm-9"><span class="badge {{ $member->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($member->status) }}</span></dd>
    </dl>
</div>
@endsection
