<?php
session_start();

include '../config/koneksi.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama_produk'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../assets/images/produk/".$gambar
    );

    mysqli_query(
        $conn,
        "INSERT INTO produk
        (nama_produk,kategori,harga,deskripsi,gambar)

        VALUES

        ('$nama','$kategori','$harga','$deskripsi','$gambar')"
    );

    header("Location: produk.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Produk</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<div class="form-card">

<h2>Tambah Produk</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text"
name="nama_produk"
placeholder="Nama Produk"
required>

<select name="kategori">

<option>Gadget</option>
<option>Photocard</option>
<option>Album</option>
<option>Fashion</option>

</select>

<input type="number"
name="harga"
placeholder="Harga"
required>

<textarea
name="deskripsi"
placeholder="Deskripsi Produk"></textarea>

<input
type="file"
name="gambar"
required>

<button
type="submit"
name="simpan">

Simpan Produk

</button>

</form>

</div>

</div>

</body>
</html>