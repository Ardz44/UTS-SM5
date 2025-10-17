<?php
// File: mahasiswa/create.php
session_start();
require_once '../config/database.php';

// Logika Tambah data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jurusan_id = (int)$_POST['jurusan_id'];
    $umur = (int)$_POST['umur'];

    mysqli_query($koneksi, "INSERT INTO mahasiswa (nama, jurusan_id, umur) VALUES ('$nama', $jurusan_id, $umur)");
    $_SESSION['pesan'] = "Mahasiswa berhasil ditambahkan!";
    header("Location: index.php");
    exit();
}

$jurusans = mysqli_query($koneksi, "SELECT * FROM jurusan WHERE deleted_at IS NULL");

include '../template/header.php';
?>

<h2>Tambah Mahasiswa</h2>
<form method="POST" action="">
    <label for="nama">Nama:</label>
    <input type="text" id="nama" name="nama" required>

    <label for="jurusan_id">Jurusan:</label>
    <select id="jurusan_id" name="jurusan_id" required>
        <option value="">-- Pilih Jurusan --</option>
        <?php while($jurusan = mysqli_fetch_assoc($jurusans)): ?>
            <option value="<?php echo $jurusan['id']; ?>"><?php echo htmlspecialchars($jurusan['nama']); ?></option>
        <?php endwhile; ?>
    </select>

    <label for="umur">Umur:</label>
    <input type="number" id="umur" name="umur" required>

    <button type="submit">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
</form>

<?php include '../template/footer.php'; ?>