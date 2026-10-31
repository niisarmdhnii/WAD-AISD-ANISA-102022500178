@extends('layouts.app')

@section('title', 'Tambah Ruang Sidang')

@section('content')
    @include('ruang._form', ['action' => route('ruang.store')])
@endsectionphp 