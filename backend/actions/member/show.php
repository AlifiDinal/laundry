<?php
if (!isset($_GET['id'])) {
    echo "
        <script>
            alert('Tidak bisa memilih ID ini');
            window.location.href = '../../pages/member/index.php'
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM tb_member WHERE id= '$id'";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$member = $result->fetch_object();
if (!$member) {
    die("Data tidak ditemukan");
}
