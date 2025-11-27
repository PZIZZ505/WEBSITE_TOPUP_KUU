<!DOCTYPE html>
<html>
<head>
    <title>Upload Game Baru</title>
</head>
<body>

<h2>Tambah Game Baru</h2>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form action="{{ route('games.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="code" placeholder="Kode Game" required><br><br>

    <input type="text" name="title" placeholder="Judul Game" required><br><br>

    <textarea name="description" placeholder="Deskripsi" required></textarea><br><br>

    <input type="text" name="denominations" placeholder="10,20,30" required><br><br>

    <input type="file" name="image" required><br><br>

    <button type="submit">Simpan</button>
</form>

<hr>

<h2>Daftar Game</h2>

@foreach ($games as $g)
    <img src="{{ asset('uploads/games/'.$g->image) }}" width="150" style="margin:10px;">
@endforeach

</body>
</html>
