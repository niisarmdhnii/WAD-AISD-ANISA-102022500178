@extends('layouts.app')

@section('title', 'Edit Ruang Sidang')

@section('content')
    @include('ruang._form', [
        'action' => route('ruang.update', $ruang->id),
        'method' => 'PUT',
    ])
@endsection