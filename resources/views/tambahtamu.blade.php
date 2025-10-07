<!DOCTYPE html>
<html>
    <head>
        <title>Buku Tamu - Tambah</title>
    </head>
    <body>
        <form action="/ProsesTambah" method="post">
            @csrf
        <h2>Tambah Tamu</h2>
        <label>Nama:</label>
        <input type="text" name="nama"><br><br>
        <label>umur:</label>
        <textarea type="number" name="number" ></textarea><br><br>
        <label>Alamat:</label>
        <textarea type="text" name="text" ></textarea>
        <button type="submit">Simpan</button>
    </body>
</html>