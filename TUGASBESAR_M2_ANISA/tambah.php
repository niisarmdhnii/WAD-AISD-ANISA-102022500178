<?php
include 'koneksi.php';
$judul = "Tambah Ruang Sidang";
$error = "";
$data = ['nama_ruang'=>'','gedung'=>'','proyektor'=>'Ada','pc'=>'Ada'];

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
        $stmt = mysqli_prepare($koneksi, "INSERT INTO ruang_sidang (nama_ruang, gedung, proyektor, pc) VALUES (?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssss", $data['nama_ruang'], $data['gedung'], $data['proyektor'], $data['pc']);
        mysqli_stmt_execute($stmt);
        header("Location: index.php");
        exit;
    }
}
include 'form.php';
