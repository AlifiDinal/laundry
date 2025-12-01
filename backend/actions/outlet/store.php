<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $nama = strtolower(escapeString($_POST['nama']));
    $alamat = escapeString($_POST['alamat']);
    $tlp = escapeString($_POST['tlp']);

    $qInsert = "INSERT INTO tb_outlet (nama, alamat, tlp) 
                VALUES('$nama', '$alamat', '$tlp')";

    
    if (mysqli_query($connect, $qInsert)) {
        echo "<script>alert('Data Berhasil Ditambah'); window.location.href='../../pages/outlet/index.php';</script>";
    } else {
        echo "<script>alert('Data Gagal Ditambah'); window.location.href='../../pages/outlet/create.php';</script>";
    }
}
?>
