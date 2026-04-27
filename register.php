<?php
include 'koneksi.php';

if (isset($_POST['daftar'])) {
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = $koneksi->prepare("SELECT id FROM akun WHERE username=?");
    $cek->bind_param("s", $user);
    $cek->execute();
    $cek->store_result();

    if ($cek->num_rows > 0) {
        echo "Username sudah dipakai!";
    } else {
        $simpan = $koneksi->prepare("INSERT INTO akun (username, password) VALUES (?, ?)");
        $simpan->bind_param("ss", $user, $pass);
        $simpan->execute();
        echo "Akun berhasil dibuat! <a href='masuk.php'>Login</a>";
    }
}
?>

<h2>Daftar</h2>
<form method="POST">
    Username: <input type="text" name="username"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button name="daftar">Daftar</button>
</form>