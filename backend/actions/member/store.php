<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $jenis_kelamin = strtoupper(escapeString($_POST['jenis_kelamin'])); // pakai huruf besar biar sesuai enum
    $name = escapeString($_POST['name']);
    $alamat = escapeString($_POST['alamat']);
    $tlp = escapeString($_POST['tlp']);

    // Validasi jenis_kelamin
    if (!in_array($jenis_kelamin, ['L', 'P'])) {
        echo "<script>alert('Jenis kelamin tidak valid!'); window.history.back();</script>";
        exit;
    }

    $qInsert = "INSERT INTO tb_member (jenis_kelamin, name, alamat, tlp) 
                VALUES('$jenis_kelamin', '$name', '$alamat', '$tlp')";

    if (mysqli_query($connect, $qInsert)) {
        echo "<script>alert('Data Berhasil Ditambah'); window.location.href='../../pages/member/index.php';</script>";
    } else {
        echo "<script>alert('Data Gagal Ditambah'); window.location.href='../../pages/member/create.php';</script>";
    }
}
?>
