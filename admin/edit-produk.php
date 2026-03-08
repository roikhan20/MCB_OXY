<?php
include "../koneksi.php";

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
$produk = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = $_POST["nama"];
  $deskripsi = $_POST["deskripsi"];
  $spesifikasi = $_POST["spesifikasi"];
  $harga = $_POST["harga"];
  $kategori = $_POST["kategori"];

  mysqli_query($conn, "UPDATE produk SET
    nama='$nama',
    deskripsi='$deskripsi',
    spesifikasi='$spesifikasi',
    harga='$harga',
    kategori='$kategori'
    WHERE id=$id");

  header("Location: dashboard.php");
}
?>

<form method="POST">
  Nama: <input type="text" name="nama" value="<?= $produk['nama'] ?>"><br>
  Deskripsi: <textarea name="deskripsi"><?= $produk['deskripsi'] ?></textarea><br>
  Spesifikasi: <textarea name="spesifikasi"><?= $produk['spesifikasi'] ?></textarea><br>
  Harga: <input type="number" name="harga" value="<?= $produk['harga'] ?>"><br>
  Kategori: <input type="text" name="kategori" value="<?= $produk['kategori'] ?>"><br>
  <button type="submit">Simpan Perubahan</button>
</form>
