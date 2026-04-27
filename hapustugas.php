<?php
include 'koneksi.php';

$id = $_GET['id'];

$stmt = $koneksi->prepare("DELETE FROM tugas WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: panel.php");
?>