@extends('layouts.app')

@section('title', 'Tambah Anggota - LiteraHub')

@section('content')
<div class="page-header">
    <div class="crumb">Modul B · Anggota & Kartu</div>
    <h2>Tambah Anggota</h2>
</div>

<div class="card card-custom p-4">
    <form method="POST" action="{{ route('members.store') }}">
        @include('members._form')
    </form>
</div>
@endsection
