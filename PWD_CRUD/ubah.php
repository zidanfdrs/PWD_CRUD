<?php
require_once 'Buku.php';
$buku = new Buku();

$id = $_GET['id'] ?? 0;

if (!$buku->tampilkanSatu($id)) {
    header("Location: index.php?status=data_tidak_ditemukan");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $buku->judul = $_POST['judul'];
    $buku->penulis = $_POST['penulis'];
    $buku->tahun_terbit = $_POST['tahun_terbit'];
    $buku->id = $id;

    if ($buku->ubah()) {
        header("Location: index.php?status=ubah_sukses");
        exit();
    } else {
        $error = "Gagal memperbarui data.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Ubah Buku</title>
<style>
    body { font-family: Arial; background: #f4f4f9; padding: 40px; }
    .container { width: 400px; margin: auto; background: white; padding: 20px; border-radius: 8px; }
    input, button { width: 100%; padding: 10px; margin-top: 10px; }
    button { background: #ffc107; border: none; color: black; }
</style>
</head>

<body>
<div class="container">
<h2>✏️ Ubah Buku</h2>

<?php if ($error): ?><p style="color:red;"><?= $error ?></p><?php endif; ?>

<form method="POST">
    <input type="text" name="judul" value="<?= $buku->judul ?>" required>
    <input type="text" name="penulis" value="<?= $buku->penulis ?>" required>
    <input type="number" name="tahun_terbit" value="<?= $buku->tahun_terbit ?>" required>
    <button type="submit">Simpan Perubahan</button>
</form>

<br>
<a href="index.php">⬅ Kembali</a>
</div>
</body>
</html>
