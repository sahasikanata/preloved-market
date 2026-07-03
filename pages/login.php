<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include '../config/koneksi.php';

$error = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );

    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if(mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

        if(password_verify(
            $password,
            $data['password']
        )){

            $_SESSION['user'] = $data['nama'];
            $_SESSION['user_id'] = $data['id'];

            header("Location: ../admin/dashboard.php");
            exit;

        }else{

            $error = "Password salah!";

        }

    }else{

        $error = "Email tidak ditemukan!";

    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - Preloved Market</title>

<link rel="stylesheet"
href="../assets/css/style.css">

<style>

body{
    background:#f5f7ff;
}

.login-box{
    width:400px;
    margin:80px auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.1);
}

.login-box h2{
    text-align:center;
    margin-bottom:20px;
    color:#6C63FF;
}

.login-box input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ddd;
    border-radius:8px;
}

.login-box button{
    width:100%;
    padding:12px;
    border:none;
    background:#6C63FF;
    color:white;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

.login-box button:hover{
    opacity:0.9;
}

.error{
    background:#ffe5e5;
    color:red;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
}

.link{
    text-align:center;
    margin-top:15px;
}

.link a{
    color:#6C63FF;
    text-decoration:none;
}

.logo{
    text-align:center;
    font-size:28px;
    font-weight:bold;
    color:#6C63FF;
    margin-bottom:10px;
}

</style>

</head>
<body>

<div class="login-box">

<div class="logo">
Preloved Market
</div>

<h2>Login</h2>

<?php if($error != ""){ ?>

<div class="error">
    <?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

<input
type="email"
name="email"
placeholder="Masukkan Email"
required>

<input
type="password"
name="password"
placeholder="Masukkan Password"
required>

<button
type="submit"
name="login">
Login
</button>

</form>

<div class="link">

Belum punya akun?

<a href="register.php">
Daftar
</a>

</div>

</div>

</body>
</html>