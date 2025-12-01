<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $name = escapeString($_POST['name']);
    $alamat = escapeString($_POST['alamat']);
    $jenis_kelamin = escapeString($_POST['jenis_kelamin']);
    $tlp = escapeString($_POST['tlp']);

    $qUpdate = "UPDATE tb_member SET name='$name', alamat='$alamat', jenis_kelamin='$jenis_kelamin', tlp='$tlp' WHERE id='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                <script>
                    alert('Data Berhasil Diedit');
                    window.location.href='../../pages/member/index.php';
                </script>    
            ";
    } else {
        echo "
                    <script>
                    alert('Data Gagal Diedit');
                    window.location.href='../../pages/member/create.php';
                </script> 
                ";
    }
}
