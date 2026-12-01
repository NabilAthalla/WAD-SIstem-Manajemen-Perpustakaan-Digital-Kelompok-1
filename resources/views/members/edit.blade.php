@extends('layouts.app')

@section('title', 'Edit Anggota - LiteraHub')

@section('content')
<div class="page-header">
    <div class="crumb">Modul B · Anggota & Kartu</div>
    <h2>Edit Anggota: {{ $member->nomor_kartu }}</h2>
</div>

<div class="card card-custom p-4">
    <form method="POST" action="{{ route('members.update', $member) }}">
        @method('PUT')
        @include('members._form')
    </form>
</div>
@endsection
