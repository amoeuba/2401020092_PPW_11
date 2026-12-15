<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tambah Buku</title>
</head>
<body>
    <h1>Tambah Buku</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('buku.store') }}">
        @csrf
        <p>Kode <input name="kode" value="{{ old('kode') }}"></p>
        <p>Judul <input name="judul" value="{{ old('judul') }}"></p>
        <p>Kategori
            <select name="kategori_id">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @selected((string)old('kategori_id') === (string)$kategori->id)>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </p>
        <button type="submit">Simpan</button>
    </form>

    <p><a href="{{ route('buku.index') }}">Kembali</a></p>
</body>
</html>