<?php
include 'koneksi.php';
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$like = "%$cari%";
$stmt = mysqli_prepare($koneksi, "SELECT * FROM ruang_sidang WHERE nama_ruang LIKE ? OR gedung LIKE ? ORDER BY id DESC");
mysqli_stmt_bind_param($stmt, "ss", $like, $like);
mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ruang Sidang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Data Ruang &amp; Fasilitas Sidang</h1>

    <div class="toolbar">
        <a class="btn btn-primary" href="tambah.php">+ Tambah Ruang</a>
        <form method="get" class="search">
            <input type="text" name="cari" placeholder="Cari ruang / gedung..." value="<?= htmlspecialchars($cari) ?>">
            <button type="submit">Cari</button>
        </form>
    </div>

    <table>
        <tr>
            <th>No</th><th>Nama Ruang</th><th>Gedung</th><th>Proyektor</th><th>PC</th><th>Aksi</th>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($query)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_ruang']) ?></td>
            <td><?= htmlspecialchars($row['gedung']) ?></td>
            <td><?= htmlspecialchars($row['proyektor']) ?></td>
            <td><?= htmlspecialchars($row['pc']) ?></td>
            <td>
                <a class="btn btn-edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                <a class="btn btn-hapus" href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
        <?php if ($no === 1) { ?>
        <tr><td colspan="6">Belum ada data.</td></tr>
        <?php } ?>
    </table>
</body>
</html>
