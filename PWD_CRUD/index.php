<?php
require_once 'Buku.php';
$buku = new Buku();

// HAPUS BUKU
if (isset($_GET['action']) && $_GET['action'] == 'hapus') {
    if ($buku->hapus($_GET['id'])) {
        header("Location: index.php?status=hapus_sukses");
    } else {
        header("Location: index.php?status=hapus_gagal");
    }
    exit();
}

$data = $buku->tampilkanSemua();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Buku</title>
<style>
    body { font-family: Arial; background: #f4f4f9; padding: 40px; }
    table { width: 100%; border-collapse: collapse; background: #fff; }
    th, td { padding: 12px; border: 1px solid #ddd; }
    th { background: #007bff; color: white; }
    .btn { padding: 6px 10px; border-radius: 4px; color: white; text-decoration: none; }
    .btn-tambah { background: #28a745; }
    .btn-ubah { background: #ffc107; color: black; }
    .btn-hapus { background: #dc3545; }
    .alert { margin-bottom: 20px; padding: 10px; border-radius: 4px; }
    .alert-success { background: #d4edda; color: #155724; }
</style>

<script>
function hapus(id, judul) {
    if (confirm("Yakin ingin menghapus: " + judul + "?")) {
        window.location = "index.php?action=hapus&id=" + id;
    }
}
</script>
</head>

<body>

<h2>📚 Daftar Buku</h2>

<?php if (isset($_GET['status']) && $_GET['status'] == 'hapus_sukses'): ?>
<div class="alert alert-success">Berhasil menghapus buku.</div>
<?php endif; ?>

<a href="tambah.php" class="btn btn-tambah">➕ Tambah Buku</a>

<table>
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Tahun</th>
    <th>Aksi</th>
</tr>

<?php 
$no = 1;
if ($data->num_rows > 0): 
while ($row = $data->fetch_assoc()): ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= htmlspecialchars($row['judul']); ?></td>
    <td><?= htmlspecialchars($row['penulis']); ?></td>
    <td><?= $row['tahun_terbit']; ?></td>
    <td>
        <a class="btn btn-ubah" href="ubah.php?id=<?= $row['id']; ?>">✏️ Ubah</a>
        <a class="btn btn-hapus" href="#" onclick="hapus(<?= $row['id']; ?>, '<?= addslashes($row['judul']); ?>')">🗑️ Hapus</a>
    </td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="5">Tidak ada data buku.</td></tr>
<?php endif; ?>
</table>

</body>
</html>
