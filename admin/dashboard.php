<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../pages/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard - Preloved Market</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<div class="sidebar">

    <h2>🛍 Preloved</h2>

    <ul>
        <li><a href="../index.php">Home</a></li>
        <li><a href="../pages/produk.php">Produk</a></li>
        <li><a href="../pages/tambah_produk.php">Tambah Produk</a></li>
        <li><a href="../pages/logout.php">Logout</a></li>
    </ul>

</div>

<div class="main-content">

    <div class="header">
        <h1>Dashboard</h1>

        <div class="user">
            Halo, <?php echo $_SESSION['user']; ?> 👋
        </div>
    </div>

    <div class="cards">

        <div class="dashboard-card">
            <h3>📱 Gadget</h3>
            <p>Jual beli smartphone dan aksesoris.</p>
        </div>

        <div class="dashboard-card">
            <h3>🎴 Photocard</h3>
            <p>Koleksi photocard idol favorit.</p>
        </div>

        <div class="dashboard-card">
            <h3>💿 Album</h3>
            <p>Album K-Pop original dan preloved.</p>
        </div>

        <div class="dashboard-card">
            <h3>👕 Fashion</h3>
            <p>Pakaian dan aksesoris bekas berkualitas.</p>
        </div>

    </div>

</div>

</body>
</html>