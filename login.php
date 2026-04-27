<?php
include 'koneksi.php';

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = $koneksi->prepare("SELECT * FROM akun WHERE username=?");
    $query->bind_param("s", $user);
    $query->execute();
    $hasil = $query->get_result();

    if ($data = $hasil->fetch_assoc()) {
        if (password_verify($pass, $data['password'])) {
            $_SESSION['id_user'] = $data['id'];
            $_SESSION['user'] = $data['username'];
            header("Location: panel.php");
        } else {
            echo "Password salah!";
        }
    } else {
        echo "User tidak ditemukan!";
    }
}
?>

<h2>Login</h2>
<form method="POST">
    Username: <input type="text" name="username"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button name="login">Masuk</button>
</form>

<p><a href="daftar.php">Buat akun</a></p>