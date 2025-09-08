<!DOCTYPE html>
<html>
<head>
    <title>Form Tambah Peminjaman</title>
    <!-- Tambahkan link Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h2 class="mb-4">Tambah Data Peminjaman</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('peminjaman.store') }}" method="POST" class="card p-4 shadow-sm">
        @csrf

        <div class="mb-3">
            <label for="id_buku" class="form-label">Judul Buku</label>
            <select name="id_buku" id="id_buku" class="form-select" required>
                @foreach ($books as $book)
                    <option value="{{ $book->id }}">{{ $book->judul }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="id_members" class="form-label">Nama Member</label>
            <select name="id_members" id="id_members" class="form-select" required>
                @foreach ($members as $member)
                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="tgl_peminjaman" class="form-label">Tanggal Peminjaman</label>
            <input type="date" name="tgl_peminjaman" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tgl_pengembalian" class="form-label">Tanggal Pengembalian</label>
            <input type="date" name="tgl_pengembalian" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>
