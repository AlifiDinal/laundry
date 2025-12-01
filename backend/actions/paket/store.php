<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    // Ambil data dari form
    $id_outlet   = (int) $_POST['id_outlet']; 
    $jenis       = escapeString($_POST['jenis']);
    $nama_paket  = escapeString($_POST['nama_paket']);
    $harga       = (int) str_replace('.', '', $_POST['harga']); // hilangkan titik pemisah ribuan

    // Validasi jenis
    $allowedJenis = ['kiloan', 'selimut', 'bed_cover', 'kaos', 'lain'];
    if (!in_array($jenis, $allowedJenis)) {
        echo "<script>alert('Kategori tidak valid!'); window.history.back();</script>";
        exit;
    }

    // Validasi outlet
    $cekOutlet = mysqli_query($connect, "SELECT id FROM tb_outlet WHERE id = '$id_outlet'");
    if (mysqli_num_rows($cekOutlet) == 0) {
        echo "<script>alert('Outlet tidak ditemukan!'); window.history.back();</script>";
        exit;
    }

    // Insert data paket
    $qInsert = "
        INSERT INTO tb_paket (id_outlet, jenis, nama_paket, harga) 
        VALUES ('$id_outlet', '$jenis', '$nama_paket', '$harga')
    ";

    if (mysqli_query($connect, $qInsert)) {
        echo "<script>
                alert('Data paket berhasil ditambahkan');
                window.location.href='../../pages/paket/index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal ditambahkan: " . mysqli_error($connect) . "');
                window.location.href='../../pages/paket/create.php';
              </script>";
    }
} else {
    header("Location: ../../pages/paket/index.php");
    exit;
}
