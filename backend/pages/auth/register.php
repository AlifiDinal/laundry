<?php
include '../../app.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link
      rel="icon"
      href="../../templates_admin/assets/img/title.png"
      type="image/x-icon"
    />
  <style>
    body {
      background: linear-gradient(135deg, #1cc88a, #36b9cc); /* gradasi fresh */
    }
    .register-card {
      max-width: 380px;
      margin: auto;
      border: none;
      border-radius: 15px;
      overflow: hidden;
    }
    .register-card .card-body {
      padding: 2rem;
    }
    .register-card h4 {
      font-weight: 700;
      color: #333;
    }
    .form-label {
      font-size: 0.9rem;
      font-weight: 500;
    }
    .btn-custom {
      background-color: #1cc88a;
      border: none;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background-color: #17a673;
    }
  </style>
</head>
<body class="d-flex align-items-center" style="height:100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow register-card">
          <div class="card-body">
            
            <!-- Judul -->
            <h4 class="text-center mb-4">Pendaftaran Kasir</h4>

            <!-- Form -->
            <form action="../../actions/auth/register.php" method="POST">
              
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukan username ...." required>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukan nama ...." required>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukan password ....." required>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Id Outlet</label>
                <select name="id_outlet" class="form-select" required>
                  <option value="">Pilih Outlet</option>
                  <?php
                  $outlets = mysqli_query($connect, "SELECT id, nama FROM tb_outlet");
                  while ($o = mysqli_fetch_assoc($outlets)) {
                    echo "<option value='{$o['id']}'>{$o['nama']}</option>";
                  }
                  ?>
                </select>
              </div>

              <!-- Hidden role -->
              <input type="hidden" name="role" value="kasir">
              
              <button type="submit" name="tombol" class="btn btn-custom w-100">Buat Akun</button>
              <p class="mt-3 text-center small text-muted">
                Udah punya akun? <a href="login.php" class="fw-semibold">Yuk Login</a>
              </p>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
