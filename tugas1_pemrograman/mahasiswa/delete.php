<?php
// File: mahasiswa/delete.php
session_start();
require_once '../config/database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Soft Delete
    mysqli_query($koneksi, "UPDATE mahasiswa SET deleted_at=NOW() WHERE id=$id");
    $_SESSION['pesan'] = "Mahasiswa berhasil dihapus!";
}
header("Location: index.php");
exit();
?>