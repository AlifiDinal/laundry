<?php
if (!isset($_GET['id'])) {
    echo "
        <script>
            alert('Tidak bisa memilih ID ini');
            window.location.href = '../../pages/detail_transaksi/index.php'
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM tb_detail_transaksi WHERE id= '$id'";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$detail_transaksi = $result->fetch_object();
if (!$detail_transaksi) {
    die("Data tidak ditemukan");
}
