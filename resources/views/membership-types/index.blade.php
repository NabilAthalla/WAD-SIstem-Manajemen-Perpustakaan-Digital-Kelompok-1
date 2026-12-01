@extends('layouts.app')

@section('title', 'Tipe Keanggotaan - LiteraHub')

@section('content')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 page-header">
    <div>
        <div class="crumb">Modul B · Anggota & Kartu</div>
        <h2>Tipe Keanggotaan</h2>
        <p>Atur durasi, batas pinjam, dan biaya tiap tipe anggota.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('members.index') }}" class="btn btn-outline-secondary px-3 py-2">Kembali ke Anggota</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('membership-types.create') }}" class="btn btn-gold px-4 py-2"><i class="bi bi-plus-lg me-1"></i> Tambah Tipe</a>
        @endif
    </div>
</div>

<div class="card card-custom p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-head">
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Durasi</th>
                    <th>Maks. Pinjam</th>
                    <th>Biaya</th>
                    <th>Anggota</th>
                    @if (auth()->user()->isAdmin())
                        <th class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($types as $type)
                    <tr>
                        <td><span class="badge bg-light text-dark border">{{ $type->kode }}</span></td>
                        <td>{{ $type->nama }}</td>
                        <td>{{ $type->durasi_bulan }} bulan</td>
                        <td>{{ $type->maks_pinjam }} buku</td>
                        <td>Rp {{ number_format($type->biaya, 0, ',', '.') }}</td>
                        <td>{{ $type->members_count }}</td>
                        @if (auth()->user()->isAdmin())
                            <td class="text-center text-nowrap">
                                <a href="{{ route('membership-types.edit', $type) }}" class="btn btn-sm btn-outline-success"><i class="bi bi-pencil-square"></i></a>
                                <form method="POST" action="{{ route('membership-types.destroy', $type) }}" class="d-inline" onsubmit="return confirm('Hapus tipe ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash3"></i></button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada tipe keanggotaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
