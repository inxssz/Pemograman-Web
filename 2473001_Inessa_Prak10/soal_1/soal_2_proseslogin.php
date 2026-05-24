<?php
$username = $_POST['username'];
$password = $_POST['password'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>2473001/Inessa</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Times New Roman', Times, serif; }
        body { padding: 30px 40px; }
        .success .title { font-size: 1.6em; font-weight: bold; color: #111; margin-bottom: 10px; }
        .success .welcome { font-size: 1.6em; font-weight: bold; color: #111; margin-bottom: 12px; }
        .success .welcome span { font-size: 1.7em; color: #0000ff; }
        .failed .msg { font-size: 1.5em; font-weight: bold; color: red; margin-bottom: 10px; }
        .failed .msg span { color: #ff0000; }
        a { display: block; font-size: 1.3em; font-weight: bold; color: #1a0dab; text-decoration: underline; }
    </style>
</head>

<body>
<?php if ($username == "admin" && $password == "admin") : ?>
    <div class="success">
        <p class="title">Login berhasil!</p>
        <p class="welcome">Selamat datang, <span><?= htmlspecialchars($username) ?>.</span></p>
        <a href="index.html">kembali ke halaman login</a>
    </div>
<?php else : ?>
    <div class="failed">
        <p class="msg">Username : <span><?= htmlspecialchars($username) ?></span> Tidak Terdaftar!</p>
        <a href="index.html">kembali ke halaman login</a>
    </div>
<?php endif; ?>
</body>
</html>