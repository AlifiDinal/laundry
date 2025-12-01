<?php
include '../../app.php';
include './show.php';

$qDelete = "DELETE FROM tb_member WHERE id = '$member->id'";
$resultMember = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

if ($result) {
    echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href='../../pages/member/index.php';
                </script>    
            ";
} else {
    echo "
                    <script>
                    alert('Data Gagal Dihapus');
                    window.location.href='../../pages/member/create.php';
                </script> 
                ";
}
