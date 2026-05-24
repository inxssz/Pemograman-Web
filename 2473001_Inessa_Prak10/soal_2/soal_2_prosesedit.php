<?php
require_once 'soal_2_koneksi.php';

$id    = $_POST['id'];
$nama  = $_POST['nama'];
$kelas = $_POST['kelas'];

if (empty($nama) || empty($kelas)) {
    echo "<script>alert('Nama dan Kelas tidak boleh kosong!'); window.history.back();</script>";
    exit;
}

$stmt = $conn->prepare("UPDATE siswa SET nama = ?, kelas = ? WHERE id = ?");
$stmt->bind_param("ssi", $nama, $kelas, $id);
$stmt->execute();

header("Location: soal_2_index.php");
exit;
?>