@extends('layouts.app')

@section('title', 'Data Ruang & Fasilitas Sidang')

@section('content')
    <div class="toolbar">
        <a class="btn btn-primary" href="{{ route('ruang.create') }}">+ Tambah Ruang</a>
        <form method="get" action="{{ route('ruang.index') }}" class="search">
            <input type="text" name="cari" placeholder="Cari ruang / gedung..." value="{{ $cari }}">
            <button type="submit">Cari</button>
        </form>
    </div>

    <table>
        <tr>
            <th>No</th><th>Nama Ruang</th><th>Gedung</th><th>Proyektor</th><th>PC</th><th>Aksi</th>
        </tr>
        @forelse ($ruang as $row)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->nama_ruang }}</td>
            <td>{{ $row->gedung }}</td>
            <td>{{ $row->proyektor }}</td>
            <td>{{ $row->pc }}</td>
            <td>
                <a class="btn btn-edit" href="{{ route('ruang.edit', $row->id) }}">Edit</a>
                <form action="{{ route('ruang.destroy', $row->id) }}" method="post" style="display:inline"
                      onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-hapus">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6">Belum ada data.</td></tr>
        @endforelse
    </table>
@endsection