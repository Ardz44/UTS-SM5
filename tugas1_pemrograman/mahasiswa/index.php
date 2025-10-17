<?php
// File: mahasiswa/index.php
session_start();
require_once '../config/database.php';
include '../template/header.php';
?>

<?php if (isset($_SESSION['pesan'])) : ?>
    <div class="alert"><?php echo $_SESSION['pesan']; unset($_SESSION['pesan']); ?></div>
<?php endif; ?>

<h2>Data Mahasiswa</h2>
<a href="create.php" class="btn">Tambah Mahasiswa</a>
<br><br>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Umur</th>
            <th class="action-cell">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = mysqli_query($koneksi, "SELECT m.id, m.nama, m.umur, j.nama as nama_jurusan FROM mahasiswa m LEFT JOIN jurusan j ON m.jurusan_id = j.id WHERE m.deleted_at IS NULL ORDER BY m.id DESC");
        while ($row = mysqli_fetch_assoc($query)) :
        ?>
            <tr>
                <td style="text-align: center;"><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                <td><?php echo htmlspecialchars($row['nama_jurusan'] ?? 'N/A'); ?></td>
                <td style="text-align: center;"><?php echo $row['umur']; ?></td>
                <td class="action-cell">
                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="action-btn edit-btn" title="Edit"><i class="fas fa-edit"></i></a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="action-btn delete-btn" title="Hapus" onclick="return confirm('Yakin ingin hapus?')"><i class="fas fa-trash-alt"></i></a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../template/footer.php'; ?>