<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 30px auto; padding: 0 15px; }
        .field { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; }
        input { padding: 6px; width: 100%; box-sizing: border-box; }
        button, a { padding: 6px 12px; text-decoration: none; border: 1px solid #888; background: #f3f4f6; color: #000; cursor: pointer; font-size: 13px; }
    </style>
</head>
<body>
    <h2>Edit Data Mahasiswa</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 12px;">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/mahasiswa/{{ $mahasiswa->id }}">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="nim">NIM</label>
            <input id="nim" type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required>
        </div>

        <div class="field">
            <label for="nama">Nama</label>
            <input id="nama" type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required>
        </div>

        <div class="field">
            <label for="jurusan">Jurusan</label>
            <input id="jurusan" type="text" name="jurusan" value="{{ old('jurusan', $mahasiswa->jurusan) }}" required>
        </div>

        <button type="submit">Update</button>
        <a href="/mahasiswa">Kembali</a>
    </form>
</body>
</html>