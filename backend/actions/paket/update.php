<?php
include '../../app.php';

$id = (int) $_GET['id'];

if (isset($_POST['tombol'])) {
    $id_outlet   = (int) $_POST['id_outlet'];
    $jenis       = escapeString($_POST['jenis']);
    $nama_paket  = escapeString($_POST['nama_paket']);
    $harga       = (int) str_replace('.', '', $_POST['harga']); 

    // Validasi outlet
    $cekOutlet = mysqli_query($connect, "SELECT id FROM tb_outlet WHERE id='$id_outlet'");
    if (mysqli_num_rows($cekOutlet) == 0) {
        echo "<script>alert('Outlet tidak ditemukan!'); window.history.back();</script>";
        exit;
    }

    $qUpdate = "UPDATE tb_paket 
        SET id_outlet='$id_outlet', jenis='$jenis', nama_paket='$nama_paket', harga='$harga' 
        WHERE id='$id'
    ";

    if (mysqli_query($connect, $qUpdate)) {
        echo "<script>alert('Data paket berhasil diupdate'); window.location.href='../../pages/paket/index.php';</script>";
    } else {
        echo "<script>alert('Data gagal diupdate: ".mysqli_error($connect)."'); window.history.back();</script>";
    }
}
?>
