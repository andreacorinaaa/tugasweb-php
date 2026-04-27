<?php
$koneksi = new mysqli("localhost", "root", "", "todo_db");

if ($koneksi->connect_error) {
    die("Gagal koneksi: " . $koneksi->connect_error);
}

session_start();
?>