<?php
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: masuk.php");
    exit();
}

$id = $_SESSION['id_user'];

$data = $koneksi->prepare("SELECT * FROM tugas WHERE user_id=?");
$data->bind_param("i", $id);
$data->execute();
$result = $data->get_result();
?>

<h2>Halo, <?php echo $_SESSION['user']; ?> 📝</h2>

<a href="tambah_tugas.php">+ Tambah Tugas</a> |
<a href="keluar.php">Logout</a>

<h3>Daftar Tugas</h3>

<table border="1">
<tr>
    <th>No</th>
    <th>Tugas</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= htmlspecialchars($row['judul']); ?></td>
    <td><?= $row['status']; ?></td>
    <td>
        <a href="hapus_tugas.php?id=<?= $row['id']; ?>">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>

</table>