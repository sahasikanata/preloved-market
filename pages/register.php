<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/koneksi.php';

$pesan = "";

if(isset($_POST['register'])){

    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $cek = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if(mysqli_num_rows($cek) > 0){

        $pesan = "Email sudah terdaftar!";

    }else{

        $simpan = mysqli_query(
            $conn,
            "INSERT INTO users(nama,email,password)
             VALUES('$nama','$email','$password')"
        );

        if($simpan){

            header("Location: login.php");
            exit;

        }else{

            $pesan = "Gagal menyimpan data: " . mysqli_error($conn);

        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="login-box">

    <h2>Register</h2>

    <?php if($pesan != ""){ ?>
        <p style="color:red;">
            <?php echo $pesan; ?>
        </p>
    <?php } ?>

    <form method="POST">

        <input
        type="text"
        name="nama"
        placeholder="Nama"
        required>

        <input
        type="email"
        name="email"
        placeholder="Email"
        required>

        <input
        type="password"
        name="password"
        placeholder="Password"
        required>

        <button
        type="submit"
        name="register">
            Register
        </button>

    </form>

</div>

</body>
</html>