<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; padding: 0 15px; }
        input { padding: 6px; margin-right: 4px; }
        button, a.btn { padding: 6px 10px; text-decoration: none; border: 1px solid #888; background: #f3f4f6; color: #000; cursor: pointer; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2>Data Mahasiswa</h2>
    <p>Total mahasiswa: {{ $total }}</p>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 12px;">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/mahasiswa">
        @csrf
        <input type="text" name="nim" placeholder="NIM" value="{{ old('nim') }}" required>
        <input type="text" name="nama" placeholder="Nama" value="{{ old('nama') }}" required>
        <input type="text" name="jurusan" placeholder="Jurusan" value="{{ old('jurusan') }}" required>
        <button type="submit">Simpan</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mahasiswa as $mhs)
                <tr>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->jurusan }}</td>
                    <td>
                        <a class="btn" href="/mahasiswa/{{ $mhs->id }}/edit">Edit</a>
                        <form method="POST" action="/mahasiswa/{{ $mhs->id }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data mahasiswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>