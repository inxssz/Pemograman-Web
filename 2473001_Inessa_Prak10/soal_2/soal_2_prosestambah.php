<?php
require_once 'soal_2_koneksi.php';

$nama  = $_POST['nama'];
$kelas = $_POST['kelas'];

if (empty($nama) || empty($kelas)) {
    echo "<script>alert('Nama dan Kelas tidak boleh kosong!'); window.history.back();</script>";
    exit;
}

$stmt = $conn->prepare("INSERT INTO siswa (nama, kelas) VALUES (?, ?)");
$stmt->bind_param("ss", $nama, $kelas);
$stmt->execute();

header("Location: soal_2_index.php");
exit;
?>