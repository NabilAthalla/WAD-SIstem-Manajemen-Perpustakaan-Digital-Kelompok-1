@extends('layouts.app')

@section('title', 'Tambah Tipe Keanggotaan - LiteraHub')

@section('content')
<div class="page-header">
    <div class="crumb">Modul B · Anggota & Kartu</div>
    <h2>Tambah Tipe Keanggotaan</h2>
</div>

<div class="card card-custom p-4">
    <form method="POST" action="{{ route('membership-types.store') }}">
        @include('membership-types._form')
    </form>
</div>
@endsection
