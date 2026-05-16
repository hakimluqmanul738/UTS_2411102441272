<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Diri</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="topbar">
        <div class="nav">
            <a class="brand" href="/">SIPMAG</a>
            <div class="menu">
                <a href="/">Home</a>
                <a href="/data-diri">Data Diri</a>
                <a href="/tempat-magang">Tempat Magang</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="box">
            <h1>Data Diri Mahasiswa</h1>

            @if (session('error'))
                <div class="error">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="error">Data masih ada yang kosong atau belum benar.</div>
            @endif

            <form action="/data-diri" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $student->name ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim" value="{{ old('nim', $student->nim ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="study_program">Program Studi</label>
                    <input type="text" id="study_program" name="study_program" value="{{ old('study_program', $student->study_program ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="phone">No HP</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $student->phone ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $student->email ?? '') }}" required>
                </div>

                <button type="submit">Simpan Data</button>
            </form>
        </div>
    </div>
</body>
</html>
