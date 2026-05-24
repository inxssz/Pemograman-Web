<?php
require_once 'soal_2_koneksi.php';

$id   = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM siswa WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: soal_2_index.php");
exit;
?>