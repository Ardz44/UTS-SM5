<?php
// File: jurusan/edit.php
session_start();
require_once '../config/database.php';

$id = $_GET['id'];

// Logika Update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    mysqli_query($koneksi, "UPDATE jurusan SET nama='$nama' WHERE id=$id");
    $_SESSION['pesan'] = "Jurusan berhasil diperbarui!";
    header("Location: index.php");
    exit();
}

// Ambil data lama
$result = mysqli_query($koneksi, "SELECT * FROM jurusan WHERE id=$id");
$data = mysqli_fetch_assoc($result);

include '../template/header.php';
?>

<h2>Edit Jurusan</h2>
<form method="POST" action="">
    <label for="nama">Nama Jurusan:</label>
    <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
    <button type="submit">Update Jurusan</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
</form>

<?php include '../template/footer.php'; ?>