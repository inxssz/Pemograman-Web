<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>2473001/Inessa</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f0f0f0; display: flex; justify-content: center; padding: 40px 20px; }
        .container { background: #fff; border: 1px solid #ccc; padding: 20px 30px; width: 400px; }
        h2 { text-align: center; margin-bottom: 20px; }
        label { display: block; font-size: 13px; margin-bottom: 5px; }
        input[type="text"] { width: 100%; padding: 6px 8px; border: 1px solid #ccc; margin-bottom: 15px; }
        .btn-simpan  { background: #5cb85c; color: #fff; padding: 5px 14px; border: none; border-radius: 3px; cursor: pointer; margin-right: 5px; }
        .btn-kembali { background: #337ab7; color: #fff; padding: 5px 14px; text-decoration: none; border-radius: 3px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Data Siswa</h2>
        <form action="proses_tambah.php" method="POST">
            <label>Nama:</label>
            <input type="text" name="nama">
            <label>Kelas:</label>
            <input type="text" name="kelas">
            <button type="submit" class="btn-simpan">Simpan</button>
            <a href="index.php" class="btn-kembali">Kembali</a>
        </form>
    </div>
</body>
</html>