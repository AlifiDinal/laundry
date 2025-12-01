<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $nama = escapeString($_POST['nama']);
    $alamat = escapeString($_POST['alamat']);
    $tlp = escapeString($_POST['tlp']);

    $qUpdate = "UPDATE tb_outlet SET nama='$nama', alamat='$alamat', tlp='$tlp' WHERE id='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                <script>
                    alert('Data Berhasil Diedit');
                    window.location.href='../../pages/outlet/index.php';
                </script>    
            ";
    } else {
        echo "
                    <script>
                    alert('Data Gagal Diedit');
                    window.location.href='../../pages/outlet/create.php';
                </script> 
                ";
    }
}
