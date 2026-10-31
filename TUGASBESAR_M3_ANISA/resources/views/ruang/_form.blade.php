@if ($errors->any())
    <div class="error">
        @foreach ($errors->all() as $e)
            <p>{{ $e }}</p>
        @endforeach
    </div>
@endif

<form method="post" action="{{ $action }}" class="form-box">
    @csrf
    @if (isset($method))
        @method($method)
    @endif

    <label>Nama Ruang</label>
    <input type="text" name="nama_ruang" required value="{{ old('nama_ruang', $ruang->nama_ruang ?? '') }}">

    <label>Gedung</label>
    <input type="text" name="gedung" required value="{{ old('gedung', $ruang->gedung ?? '') }}">

    <label>Proyektor</label>
    <select name="proyektor">
        @foreach (['Ada', 'Tidak Ada'] as $o)
            <option value="{{ $o }}" @selected(old('proyektor', $ruang->proyektor ?? 'Ada') == $o)>{{ $o }}</option>
        @endforeach
    </select>

    <label>PC</label>
    <select name="pc">
        @foreach (['Ada', 'Tidak Ada'] as $o)
            <option value="{{ $o }}" @selected(old('pc', $ruang->pc ?? 'Ada') == $o)>{{ $o }}</option>
        @endforeach
    </select>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a class="btn" href="{{ route('ruang.index') }}">Batal</a>
</form>