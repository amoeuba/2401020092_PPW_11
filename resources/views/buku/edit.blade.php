<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Ubah Buku</title>
</head>
<body>
    <h1>Ubah Buku</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('buku.update', $buku) }}">
        @csrf
        @method('PUT')
        <p>Kode <input name="kode" value="{{ old('kode', $buku->kode) }}"></p>
        <p>Judul <input name="judul" value="{{ old('judul', $buku->judul) }}"></p>
        <p>Kategori
            <select name="kategori_id">
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @selected((string)old('kategori_id', $buku->kategori_id) === (string)$kategori->id)>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </p>
        <button type="submit">Perbarui</button>
    </form>

    <p><a href="{{ route('buku.index') }}">Kembali</a></p>
</body>
</html>