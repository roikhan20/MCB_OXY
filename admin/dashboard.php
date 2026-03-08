<?php
session_start();
if (!isset($_SESSION["admin"])) {
  header("Location: login.php");
  exit;
}
include "../koneksi.php";

$result = mysqli_query($conn, "SELECT * FROM produk");
?>

<h2>Daftar Produk</h2>
<a href="tambah-produk.php">+ Tambah Produk</a>
<table border="1" cellpadding="10">
  <tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Harga</th>
    <th>Kategori</th>
    <th>Aksi</th>
  </tr>
  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['nama'] ?></td>
    <td>Rp<?= number_format($row['harga']) ?></td>
    <td><?= $row['kategori'] ?></td>
    <td>
      <a href="edit-produk.php?id=<?= $row['id'] ?>">Edit</a> |
      <a href="hapus-produk.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus produk ini?')">Hapus</a>
    </td>
  </tr>
  <?php } ?>
</table>
