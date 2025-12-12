<?php
require_once 'Buku.php';
$buku = new Buku();
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $buku->judul = $_POST['judul'];
    $buku->penulis = $_POST['penulis'];
    $buku->tahun_terbit = $_POST['tahun_terbit'];

    if ($buku->tambah()) {
        header("Location: index.php?status=tambah_sukses");
        exit();
    } else {
        $error = "Gagal menambah data.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Tambah Buku</title>
<style>
    body { font-family: Arial; background: #f4f4f9; padding: 40px; }
    .container { width: 400px; margin: auto; background: white; padding: 20px; border-radius: 8px; }
    input, button { width: 100%; padding: 10px; margin-top: 10px; }
    button { background: #28a745; color: white; border: none; }
</style>
</head>

<body>
<div class="container">
<h2>➕ Tambah Buku</h2>

<?php if ($error): ?><p style="color:red;"><?= $error ?></p><?php endif; ?>

<form method="POST">
    <input type="text" name="judul" placeholder="Judul" required>
    <input type="text" name="penulis" placeholder="Penulis" required>
    <input type="number" name="tahun_terbit" placeholder="Tahun Terbit" required>
    <button type="submit">Simpan</button>
</form>

<br>
<a href="index.php">⬅ Kembali</a>
</div>
</body>
</html>
