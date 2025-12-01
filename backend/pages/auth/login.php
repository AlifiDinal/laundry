<?php  
  session_start();  
  include '../../app.php';  

  if(isset($_SESSION['nama'])){
      echo "
          <script>
              alert('Anda Harus Logout Dahulu');
              window.location.href='../dashboard/index.php';
          </script>
      ";    
  }  
?>  

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="../../templates_admin/assets/img/title.png" type="image/x-icon" />
  <style>
    body {
      background: linear-gradient(135deg, #4e73df, #1cc88a);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Segoe UI", sans-serif;
    }
    .login-card {
      max-width: 400px;
      width: 100%;
      border: none;
      border-radius: 20px;
      backdrop-filter: blur(15px);
      background: rgba(255, 255, 255, 0.9);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      animation: fadeIn 0.6s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px);}
      to { opacity: 1; transform: translateY(0);}
    }
    .login-card .card-body {
      padding: 2.5rem;
    }
    .logo-wrapper {
      text-align: center;
      margin-bottom: 1.5rem;
    }
    .logo-wrapper img {
      height: 90px;
      margin-bottom: 0.8rem;
    }
    .btn-primary {
      background: linear-gradient(135deg, #4e73df, #1cc88a);
      border: none;
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }
    .form-control {
      border-radius: 12px;
      padding: 0.7rem 1rem;
    }
  </style>
</head>
<body>
  <div class="card login-card">
    <div class="card-body">
      <!-- Logo -->
      <div class="logo-wrapper">
        <img src="../../templates_admin/assets/img/lauwndry.png" alt="Logo Laundry">
        <h5 class="fw-bold text-primary">Laundry Mawar</h5>
      </div>

      <!-- Judul -->
      <h4 class="text-center fw-bold mb-4">Login</h4>

      <!-- Form -->
      <form action="../../actions/auth/login.php" method="POST">
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="nama" class="form-control" placeholder="Masukkan nama..." required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Masukkan password..." required>
        </div>

        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>

        <p class="mt-3 text-center small text-muted">
          Belum punya akun? <a href="register.php" class="fw-semibold">Yuk Buat</a>
        </p>
      </form>
    </div>
  </div>
</body>
</html>
