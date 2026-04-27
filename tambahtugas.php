<?php
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: masuk.php");
    exit();
}

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $status = $_POST['status'];
    $user_id = $_SESSION['id_user'];

    $stmt = $koneksi->prepare("INSERT INTO tugas (judul, status, user_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $judul, $status, $user_id);
    $stmt->execute();

    header("Location: panel.php");
}
?>

<h2>Tambah Tugas</h2>

<form method="POST">
    Judul: <input type="text" name="judul"><br><br>
    Status:
    <select name="status">
        <option value="Belum">Belum</option>
        <option value="Selesai">Selesai</option>
    </select><br><br>

    <button name="simpan">Simpan</button>
</form>