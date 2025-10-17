<?php
// File: mahasiswa/edit.php
session_start();
require_once '../config/database.php';

$id = $_GET['id'];

// Logika Update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jurusan_id = (int)$_POST['jurusan_id'];
    $umur = (int)$_POST['umur'];
    
    mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama', jurusan_id=$jurusan_id, umur=$umur WHERE id=$id");
    $_SESSION['pesan'] = "Mahasiswa berhasil diperbarui!";
    header("Location: index.php");
    exit();
}

// Ambil data lama mahasiswa
$result = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id=$id");
$data = mysqli_fetch_assoc($result);

// Ambil semua jurusan untuk dropdown
$jurusans = mysqli_query($koneksi, "SELECT * FROM jurusan WHERE deleted_at IS NULL");

include '../template/header.php';
?>

<h2>Edit Mahasiswa</h2>
<form method="POST" action="">
    <label for="nama">Nama:</label>
    <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required>

    <label for="jurusan_id">Jurusan:</label>
    <select id="jurusan_id" name="jurusan_id" required>
        <option value="">-- Pilih Jurusan --</option>
        <?php while($jurusan = mysqli_fetch_assoc($jurusans)): ?>
            <option value="<?php echo $jurusan['id']; ?>" <?php if($jurusan['id'] == $data['jurusan_id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($jurusan['nama']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label for="umur">Umur:</label>
    <input type="number" id="umur" name="umur" value="<?php echo $data['umur']; ?>" required>

    <button type="submit">Update</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
</form>

<?php include '../template/footer.php'; ?>