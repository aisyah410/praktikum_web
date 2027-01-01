<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku</title>
</head>
<body>

<h1>Daftar Buku</h1>

<p>
    Masuk sebagai {{ auth()->user()->name }}
    ({{ auth()->user()->role }})
</p>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Keluar</button>
</form>

@can('kelola-buku')
    <p>
        <a href="{{ route('buku.create') }}">Tambah Buku</a>
    </p>
@endcan

@if (session('status'))
    <p>{{ session('status') }}</p>
@endif

@if ($errors->any())
    <div>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="GET" action="{{ route('buku.index') }}">
    <label for="cari">Cari buku:</label>
    <input
        type="text"
        name="cari"
        id="cari"
        value="{{ $cari }}"
        placeholder="Masukkan kode atau judul buku"
    >

    <label for="kategori_id">Kategori:</label>
    <select name="kategori_id" id="kategori_id">
        <option value="">Semua Kategori</option>

        @foreach ($kategoris as $kategori)
            <option
                value="{{ $kategori->id }}"
                {{ $kategoriId == $kategori->id ? 'selected' : '' }}
            >
                {{ $kategori->nama }}
            </option>
        @endforeach
    </select>

    <button type="submit">Filter</button>
    <a href="{{ route('buku.index') }}">Reset</a>
</form>

<table border="1" cellpadding="8">
    <tr>
        <th>Kode</th>
        <th>Judul</th>
        <th>Kategori</th>

        @can('kelola-buku')
            <th>Aksi</th>
        @endcan
    </tr>

    @forelse ($bukus as $buku)
    <tr>
        <td>{{ $buku->kode }}</td>
        <td>{{ $buku->judul }}</td>
        <td>{{ $buku->kategori->nama }}</td>

        @can('kelola-buku')
            <td>
                <a href="{{ route('buku.edit', $buku) }}">Ubah</a>

                <form action="{{ route('buku.destroy', $buku) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit">Hapus</button>
                </form>
            </td>
        @endcan
    </tr>
    @empty
    <tr>
        @can('kelola-buku')
            <td colspan="4">Data buku tidak ditemukan.</td>
        @else
            <td colspan="3">Data buku tidak ditemukan.</td>
        @endcan
    </tr>
    @endforelse

</table>

</body>
</html>