<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tempat Magang</title>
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
        <h1 class="page-title">Tempat Magang</h1>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if ($student)
            <div class="info">Login sebagai: <strong>{{ $student->name }}</strong> / {{ $student->nim }}</div>
        @else
            <div class="info">Isi data diri dulu sebelum mendaftar. <a class="button" href="/data-diri">Isi Data Diri</a></div>
        @endif

        <div class="grid">
            @forelse ($internships as $internship)
                <div class="card">
                    <h2>{{ $internship->title }}</h2>
                    <p><strong>Perusahaan:</strong> {{ $internship->company->name }}</p>
                    <p><strong>Divisi:</strong> {{ $internship->division }}</p>
                    <p><strong>Lokasi:</strong> {{ $internship->location }}</p>
                    <p><strong>Kuota:</strong> {{ $internship->quota }} mahasiswa</p>
                    <p><strong>Syarat:</strong> {{ $internship->requirements }}</p>

                    <form action="/tempat-magang/{{ $internship->id }}/daftar" method="POST">
                        @csrf
                        <textarea name="notes" rows="3" placeholder="Catatan singkat untuk perusahaan"></textarea>
                        <button type="submit">Daftar</button>
                    </form>
                </div>
            @empty
                <div class="card">Belum ada tempat magang.</div>
            @endforelse
        </div>
    </div>
</body>
</html>
