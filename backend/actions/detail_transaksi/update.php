<?php
include '../../app.php';

$id = (int) $_GET['id'];

if (isset($_POST['tombol'])) {
    $id_transaksi = escapeString($_POST['id_transaksi']);
    $id_paket     = escapeString($_POST['id_paket']);
    $qty          = escapeString($_POST['qty']);
    $keterangan   = escapeString($_POST['keterangan']);

    // Validasi id_transaksi
    $cekTransaksi = mysqli_query($connect, "SELECT id FROM tb_transaksi WHERE id = '$id_transaksi'");
    if (mysqli_num_rows($cekTransaksi) == 0) {
        echo "<script>alert('Transaksi tidak ditemukan!'); window.history.back();</script>";
        exit;
    }

    // Validasi id_paket
    $cekPaket = mysqli_query($connect, "SELECT id FROM tb_paket WHERE id = '$id_paket'");
    if (mysqli_num_rows($cekPaket) == 0) {
        echo "<script>alert('Paket tidak ditemukan!'); window.history.back();</script>";
        exit;
    }

    // Insert ke tabel detail_transaksi
    $qInsert = "UPDATE tb_detail_transaksi SET id_transaksi='$id_transaksi', id_paket='$id_paket', qty='$qty', keterangan='$keterangan') 
                WHERE id='$id'
                ";

    if (mysqli_query($connect, $qInsert)) {
        echo "<script>alert('Data Berhasil Diedit'); window.location.href='../../pages/detail_transaksi/index.php';</script>";
    } else {
        echo "<script>alert('Data Gagal Diedit'); window.history.back();</script>";
    }
}
?>
