<?php

include '../config/koneksi.php';

$kategori = "";

if(isset($_GET['kategori'])){

    $kategori = $_GET['kategori'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM produk
         WHERE kategori='$kategori'"
    );

}else{

    $query = mysqli_query(
        $conn,
        "SELECT * FROM produk"
    );

}

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Produk - Preloved Market</title>

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<nav>

<div class="logo">
🛍 Preloved Market
</div>

<ul>

<li>
<a href="../index.php">
Home
</a>
</li>

<li>
<a href="../admin/dashboard.php">
Dashboard
</a>
</li>

</ul>

</nav>

<div class="container">

<h1 class="judul">

<?php

if($kategori != ""){

    echo "Kategori : ".$kategori;

}else{

    echo "Semua Produk";

}

?>

</h1>

<div class="filter">

<a href="produk.php">
Semua
</a>

<a href="produk.php?kategori=Gadget">
Gadget
</a>

<a href="produk.php?kategori=Photocard">
Photocard
</a>

<a href="produk.php?kategori=Album">
Album
</a>

<a href="produk.php?kategori=Fashion">
Fashion
</a>

</div>

<div class="produk-container">

<?php

while($row = mysqli_fetch_assoc($query)){

?>

<div class="produk-card">

<img
src="../assets/images/produk/<?php echo $row['gambar']; ?>"
alt="produk">

<div class="produk-body">

<span class="badge">
<?php echo $row['kategori']; ?>
</span>

<h3>
<?php echo $row['nama_produk']; ?>
</h3>

<p class="harga">
Rp <?php echo number_format($row['harga']); ?>
</p>

<p class="deskripsi">
<?php echo $row['deskripsi']; ?>
</p>

<button>
Lihat Detail
</button>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>