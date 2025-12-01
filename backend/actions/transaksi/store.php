<?php
include '../../../config/connections.php';

if (isset($_POST['tombol'])) {
    $id_outlet      = mysqli_real_escape_string($connect, $_POST['id_outlet']);
    $kode_invoice   = mysqli_real_escape_string($connect, $_POST['kode_invoice']);
    $id_member      = mysqli_real_escape_string($connect, $_POST['id_member']);
    $tgl            = mysqli_real_escape_string($connect, $_POST['tgl']);
    $batas_waktu    = mysqli_real_escape_string($connect, $_POST['batas_waktu']);
    $biaya_tambahan = mysqli_real_escape_string($connect, $_POST['biaya_tambahan']);
    $diskon         = mysqli_real_escape_string($connect, $_POST['diskon']);
    $pajak          = mysqli_real_escape_string($connect, $_POST['pajak']);
    $status         = mysqli_real_escape_string($connect, $_POST['status']);
    $dibayar        = mysqli_real_escape_string($connect, $_POST['dibayar']);
    $id_user        = mysqli_real_escape_string($connect, $_POST['id_user']);

    // tgl_bayar bisa kosong
    if (!empty($_POST['tgl_bayar'])) {
        $tgl_bayar = "'" . date('Y-m-d H:i:s', strtotime($_POST['tgl_bayar'])) . "'";
    } else {
        $tgl_bayar = "NULL"; // biarkan kosong di database
    }

    $query = "
        INSERT INTO tb_transaksi 
        (id_outlet, kode_invoice, id_member, tgl, batas_waktu, tgl_bayar, biaya_tambahan, diskon, pajak, status, dibayar, id_user)
        VALUES 
        ('$id_outlet', '$kode_invoice', '$id_member', '$tgl', '$batas_waktu', $tgl_bayar, '$biaya_tambahan', '$diskon', '$pajak', '$status', '$dibayar', '$id_user')
    ";

    if (mysqli_query($connect, $query)) {
        echo "<script>
                alert('Transaksi berhasil ditambahkan!');
                window.location.href='../../pages/transaksi/index.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($connect);
    }
}
?>
    