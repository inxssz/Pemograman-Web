<?php
require_once 'soal_2_koneksi.php';
$result = $conn->query("SELECT * FROM siswa");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>2473001/Inessa</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f0f0f0; display: flex; justify-content: center; padding: 40px 20px; }
        .container { background: #fff; border: 1px solid #ccc; padding: 20px 30px; width: 500px; }
        h2 { text-align: center; margin-bottom: 15px; }
        .btn-tambah { background: #5cb85c; color: #fff; padding: 5px 12px; text-decoration: none; border-radius: 3px; font-size: 13px; display: inline-block; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid #ddd; }
        thead tr { background: #f5f5f5; }
        .btn-edit  { background: #5bc0de; color: #fff; padding: 3px 10px; border-radius: 3px; text-decoration: none; font-size: 12px; margin-right: 3px; }
        .btn-hapus { background: #d9534f; color: #fff; padding: 3px 10px; border-radius: 3px; text-decoration: none; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Data Siswa</h2>
        <a href="tambah.php" class="btn-tambah">Tambah Data</a>
        <table>
            <thead>
                <tr><th>ID</th><th>Nama</th><th>Kelas</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['kelas']) ?></td>
                            <td>
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                                <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-hapus"
                                   onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center;color:#888;">Belum ada data.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>