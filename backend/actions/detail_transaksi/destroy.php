<?php
include '../../app.php';
include './show.php';

$qDelete = "DELETE FROM tb_detail_transaksi WHERE id = '$detail_transaksi->id'";
$resultdetail_transaksi = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

if ($result) {
    echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href='../../pages/detail_transaksi/index.php';
                </script>    
            ";
} else {
    echo "
                    <script>
                    alert('Data Gagal Dihapus');
                    window.location.href='../../pages/detail_transaksi/create.php';
                </script> 
                ";
}
