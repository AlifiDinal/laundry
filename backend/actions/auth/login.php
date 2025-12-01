<?php
session_start();
include '../../app.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = htmlspecialchars($_POST['nama']);
    $password = htmlspecialchars($_POST['password']);

    $qSelect = "SELECT * FROM tb_users WHERE nama = ?";
    $stmt = $connect->prepare($qSelect);
    $stmt->bind_param("s", $nama);
    $stmt->execute();
    $result = $stmt->get_result();
      
    if ($result->num_rows > 0) {
        $row = $result->fetch_object();

        if (password_verify($password, $row->password)) {
            // simpan session
            $_SESSION['id'] = $row->id;
            $_SESSION['nama'] = $row->nama;
            $_SESSION['role'] = $row->role;

            // 🚀 log aktivitas login
            logActivity($connect, $row->id, 'Login', 'User berhasil login ke sistem');

            echo "
                <script>
                    alert('Berhasil login sebagai {$row->role}');
                    window.location.href='../../pages/dashboard/index.php';
                </script>    
            ";
        } else {
            echo "
                <script>
                    alert('Password Salah');
                    window.location.href='../../pages/auth/login.php';
                </script>
            ";   
        }
    } else {
        echo "
            <script>
                alert('Nama salah atau belum terdaftar');
                window.location.href='../../pages/auth/login.php';
            </script>
        ";
    }
}
?>
