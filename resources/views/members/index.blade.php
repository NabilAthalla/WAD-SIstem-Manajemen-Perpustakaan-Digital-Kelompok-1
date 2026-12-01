@extends('layouts.app')

@section('title', 'Anggota & Kartu - LiteraHub')

@section('content')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 page-header">
    <div>
        <div class="crumb">Modul B · Anggota & Kartu</div>
        <h2>Daftar Anggota</h2>
        <p>Kelola profil anggota, nomor kartu otomatis, dan cetak ID card.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('membership-types.index') }}" class="btn btn-outline-secondary px-3 py-2">
            <i class="bi bi-tags me-1"></i> Tipe Keanggotaan
        </a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('members.create') }}" class="btn btn-gold px-4 py-2">
                <i class="bi bi-plus-lg me-1"></i> Tambah Anggota
            </a>
        @endif
    </div>
</div>

<div class="card card-custom p-3">
    <form method="GET" action="{{ route('members.index') }}" class="row g-2 mb-3">
        <div class="col-12 col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama, nomor kartu, atau email...">
        </div>
        <div class="col-6 col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <select name="membership_type_id" class="form-select">
                <option value="">Semua tipe</option>
                @foreach ($types as $type)
                    <option value="{{ $type->id }}" @selected((string) request('membership_type_id') === (string) $type->id)>{{ $type->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-1 d-grid">
            <button class="btn btn-gold"><i class="bi bi-search"></i></button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-head">
                <tr>
                    <th>No</th>
                    <th>Nomor Kartu</th>
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th>Berlaku s.d.</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $member)
                    <tr>
                        <td>{{ $members->firstItem() + $loop->index }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $member->nomor_kartu }}</span></td>
                        <td>
                            <a href="{{ route('members.show', $member) }}" class="fw-bold text-decoration-none">{{ $member->nama }}</a><br>
                            <small class="text-muted">{{ $member->email }}</small>
                        </td>
                        <td>{{ $member->membershipType->nama ?? '-' }}</td>
                        <td>
                            {{ $member->tanggal_berlaku?->format('d/m/Y') }}
                            @if ($member->isExpired())
                                <span class="badge bg-danger">Kedaluwarsa</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $member->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($member->status) }}</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('members.show', $member) }}" class="btn btn-sm btn-outline-primary" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('members.card', $member) }}" class="btn btn-sm btn-outline-warning" target="_blank" title="Cetak kartu"><i class="bi bi-person-vcard"></i></a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-outline-success" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                <form method="POST" action="{{ route('members.destroy', $member) }}" class="d-inline" onsubmit="return confirm('Hapus anggota ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash3"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data anggota.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $members->links() }}</div>
</div>
@endsection
