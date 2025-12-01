<?php
include '../../app.php';
include './show.php';

$qDelete = "DELETE FROM tb_outlet WHERE id = '$outlet->id'";
$resultOutlet = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

if ($result) {
    echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href='../../pages/outlet/index.php';
                </script>    
            ";
} else {
    echo "
                    <script>
                    alert('Data Gagal Dihapus');
                    window.location.href='../../pages/outlet/create.php';
                </script> 
                ";
}
