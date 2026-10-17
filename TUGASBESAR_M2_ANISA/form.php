<?php ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $judul ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1><?= $judul ?></h1>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post" class="form-box">
        <label>Nama Ruang</label>
        <input type="text" name="nama_ruang" required value="<?= htmlspecialchars($data['nama_ruang']) ?>">

        <label>Gedung</label>
        <input type="text" name="gedung" required value="<?= htmlspecialchars($data['gedung']) ?>">

        <label>Proyektor</label>
        <select name="proyektor">
            <?php foreach (['Ada','Tidak Ada'] as $o) echo "<option ".($data['proyektor']==$o?'selected':'').">$o</option>"; ?>
        </select>

        <label>PC</label>
        <select name="pc">
            <?php foreach (['Ada','Tidak Ada'] as $o) echo "<option ".($data['pc']==$o?'selected':'').">$o</option>"; ?>
        </select>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a class="btn" href="index.php">Batal</a>
    </form>
</body>
</html>
