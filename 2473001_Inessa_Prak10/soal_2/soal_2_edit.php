<?php
require_once 'soal_2_koneksi.php';
$id   = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM siswa WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$siswa = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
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
        .btn-update  { background: #5cb85c; color: #fff; padding: 5px 14px; border: none; border-radius: 3px; cursor: pointer; margin-right: 5px; }
        .btn-kembali { background: #337ab7; color: #fff; padding: 5px 14px; text-decoration: none; border-radius: 3px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Data Siswa</h2>
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id" value="<?= $siswa['id'] ?>">
            <label>Nama:</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($siswa['nama']) ?>">
            <label>Kelas:</label>
            <input type="text" name="kelas" value="<?= htmlspecialchars($siswa['kelas']) ?>">
            <button type="submit" class="btn-update">Update</button>
            <a href="index.php" class="btn-kembali">Kembali</a>
        </form>
    </div>
</body>
</html>