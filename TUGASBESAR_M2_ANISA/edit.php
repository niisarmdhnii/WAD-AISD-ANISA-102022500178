<?php
include 'koneksi.php';
$id = (int)($_GET['id'] ?? 0);
$judul = "Edit Ruang Sidang";
$error = "";

$stmt = mysqli_prepare($koneksi, "SELECT * FROM ruang_sidang WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$data) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nama_ruang' => trim($_POST['nama_ruang']),
        'gedung'     => trim($_POST['gedung']),
        'proyektor'  => $_POST['proyektor'],
        'pc'         => $_POST['pc'],
    ];
    if ($data['nama_ruang'] === '' || $data['gedung'] === '') {
        $error = "Nama ruang dan gedung wajib diisi.";
    } else {
        $stmt = mysqli_prepare($koneksi, "UPDATE ruang_sidang SET nama_ruang=?, gedung=?, proyektor=?, pc=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssssi", $data['nama_ruang'], $data['gedung'], $data['proyektor'], $data['pc'], $id);
        mysqli_stmt_execute($stmt);
        header("Location: index.php");
        exit;
    }
}
include 'form.php';
