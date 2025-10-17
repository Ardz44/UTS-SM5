<?php
// File: jurusan/index.php
session_start();
require_once '../config/database.php';
include '../template/header.php';

// Logika untuk Tambah data
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_jurusan'])) {
    $nama_jurusan = mysqli_real_escape_string($koneksi, $_POST['nama']);
    mysqli_query($koneksi, "INSERT INTO jurusan (nama) VALUES ('$nama_jurusan')");
    $_SESSION['pesan'] = "Jurusan berhasil ditambahkan!";
    header("Location: index.php");
    exit();
}
?>

<?php if (isset($_SESSION['pesan'])) : ?>
    <div class="alert"><?php echo $_SESSION['pesan']; unset($_SESSION['pesan']); ?></div>
<?php endif; ?>

<h2>Manajemen Jurusan</h2>
<form method="POST" action="">
    <label for="nama">Nama Jurusan:</label>
    <input type="text" id="nama" name="nama" required>
    <button type="submit" name="tambah_jurusan">Tambah Jurusan</button>
</form>
<hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">

<h3>Daftar Jurusan</h3>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Jurusan</th>
            <th class="action-cell">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM jurusan WHERE deleted_at IS NULL ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($query)) :
        ?>
            <tr>
                <td style="text-align: center;"><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                <td class="action-cell">
                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="action-btn edit-btn" title="Edit"><i class="fas fa-edit"></i></a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="action-btn delete-btn" title="Hapus" onclick="return confirm('Yakin ingin hapus?')"><i class="fas fa-trash-alt"></i></a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../template/footer.php'; ?>