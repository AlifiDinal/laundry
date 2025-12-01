<?php
include '../../app.php';
session_start();

// Cegah akses kalau belum login
if (!isset($_SESSION['role'])) {
    echo "
        <script>
            alert('Silakan login terlebih dahulu');
            window.location.href='../../pages/auth/login.php';
        </script>
    ";
    exit;
}

// // Batasi hanya admin & kasir yang bisa buat akun
// if (!in_array($_SESSION['role'], ['admin', 'kasir'])) {
//     echo "
//         <script>
//             alert('Anda tidak memiliki akses untuk membuat akun');
//             window.location.href='../../pages/auth/login.php';
//         </script>
//     ";
//     exit;
// }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($connect, $_POST['nama']);
    $username = mysqli_real_escape_string($connect, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $id_outlet = (int) $_POST['id_outlet'];

    // Role ditentukan server, bukan dari form
    $role = 'kasir';
    if ($_SESSION['role'] === 'admin' && isset($_POST['role'])) {
        // Admin boleh pilih role (admin/kasir)
        $allowed_roles = ['admin', 'kasir'];
        if (in_array($_POST['role'], $allowed_roles)) {
            $role = $_POST['role'];
        }
    }

    $qInsert = "INSERT INTO tb_users (nama, username, password, id_outlet, role) 
                VALUES ('$nama', '$username', '$password', '$id_outlet', '$role')";

    if (mysqli_query($connect, $qInsert)) {
        echo "
            <script>
                alert('Akun Berhasil Dibuat');
                window.location.href='../../pages/auth/login.php';
            </script>    
        ";
    } else {
        echo "
            <script>
                alert('Akun Gagal Dibuat: " . mysqli_error($connect) . "');
                window.location.href='../../pages/auth/register.php';
            </script> 
        ";
    }
}
?>
