<?php
if (!isset($_GET['id'])) {
    echo "
        <script>
            alert('Tidak bisa memilih ID ini');
            window.location.href = '../../pages/outlet/index.php'
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM tb_outlet WHERE id= '$id'";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$outlet = $result->fetch_object();
if (!$outlet) {
    die("Data tidak ditemukan");
}
