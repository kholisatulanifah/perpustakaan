<!DOCTYPE html>
<html>
<head>
    <title>Edit Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h1 class="mb-4">Edit Peminjaman</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST" class="card p-4 shadow">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="id_buku" class="form-label">Judul Buku:</label>
            <select name="id_buku" class="form-select" required>
                @foreach($books as $book)
                    <option value="{{ $book->id }}" {{ $book->id == $peminjaman->id_buku ? 'selected' : '' }}>
                        {{ $book->judul }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="id_members" class="form-label">Nama Member:</label>
            <select name="id_members" class="form-select" required>
                @foreach($members as $member)
                    <option value="{{ $member->id }}" {{ $member->id == $peminjaman->id_members ? 'selected' : '' }}>
                        {{ $member->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="tgl_peminjaman" class="form-label">Tanggal Peminjaman:</label>
            <input type="date" name="tgl_peminjaman" class="form-control" value="{{ $peminjaman->tgl_peminjaman }}" required>
        </div>

        <div class="mb-3">
            <label for="tgl_pengembalian" class="form-label">Tanggal Pengembalian:</label>
            <input type="date" name="tgl_pengembalian" class="form-control" value="{{ $peminjaman->tgl_pengembalian }}">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
