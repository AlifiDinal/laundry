<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../../config/connections.php';

if ($_SESSION['role'] === 'admin'):
?>

<div class="container-fluid">
  <div class="page-inner">
    <!-- Header -->
    <div class="text-center py-5">
      <h2 class="fw-bold mb-2 mt-4 text-dark d  isplay-5">
        <i class="bi bi-house-door-fill text-purple me-2"></i>Selamat Datang
      </h2>
      <h5 class="text-muted">Dashboard Statistik & Aktivitas Terbaru</h5>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-4 text-center">

      <div class="col-sm-6 col-md-4">
        <a href="../outlet/index.php" class="text-decoration-none d-block">
          <div class="card border-0 shadow-lg rounded-4 text-white bg-gradient-primary hover-card">
            <div class="card-body p-2">
              <i class="bi bi-shop display-4 mb-3"></i>
              <h5 class="fw-bold">Total Outlet</h5>
              <h3 class="fw-bold">
                <?= mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as total FROM tb_outlet"))['total']; ?>
              </h3>
            </div>
          </div>
        </a>
      </div>

      <!-- Member -->
      <div class="col-sm-6 col-md-4">
        <a href="../member/index.php" class="text-decoration-none d-block">
          <div class="card border-0 shadow-lg rounded-4 text-white bg-gradient-success hover-card">
            <div class="card-body p-2">
              <i class="bi bi-people-fill display-4 mb-3"></i>
              <h5 class="fw-bold">Total Member</h5>
              <h3 class="fw-bold">
                <?= mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as total FROM tb_member"))['total']; ?>
              </h3>
            </div>
          </div>
        </a>
      </div>

      <!-- Transaksi -->
      <div class="col-sm-6 col-md-4">
        <a href="../transaksi/index.php" class="text-decoration-none d-block">
          <div class="card border-0 shadow-lg rounded-4 text-white bg-gradient-warning hover-card">
            <div class="card-body p-2">
              <i class="bi bi-receipt-cutoff display-4 mb-3"></i>
              <h5 class="fw-bold">Total Transaksi</h5>
              <h3 class="fw-bold">
                <?= mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as total FROM tb_transaksi"))['total']; ?>
              </h3>
            </div>
          </div>
        </a>
      </div>
    </div>


    <!-- Tabel Transaksi Terbaru -->
    <div class="card shadow-sm border-0 rounded-4 mt-5">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history text-purple me-2"></i> Transaksi Terbaru</h5>
          <a href="../transaksi/index.php" class="btn btn-sm btn-purple">
            <i class="bi bi-arrow-right-circle "></i> Lihat Semua
          </a>
        </div>

        <div class="table-responsive">
          <table id="dataTable" class="table table-hover align-middle table-bordered">
            <thead class="table-primary text-center">
              <tr>
                <th>No</th>
                <th>Outlet</th>
                <th>Tanggal Bayar</th>
                <th>Member</th>
                <th>Invoice</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody class="text-center">
              <?php
              $qtransaksiDashboard = "
                SELECT 
                  t.id,
                  t.kode_invoice,
                  t.tgl_bayar,
                  t.status,
                  o.nama AS nama_outlet,
                  m.name AS nama_member
                FROM tb_transaksi t
                LEFT JOIN tb_outlet o ON t.id_outlet = o.id
                LEFT JOIN tb_member m ON t.id_member = m.id
                ORDER BY t.id DESC
                LIMIT 5
              ";
              $resultDashboard = mysqli_query($connect, $qtransaksiDashboard);
              $no = 1;
              while ($item = mysqli_fetch_object($resultDashboard)):
                $badgeClass = "secondary";
                switch (strtolower($item->status)) {
                  case "baru": $badgeClass = "info"; break;
                  case "proses": $badgeClass = "primary"; break;
                  case "selesai": $badgeClass = "success"; break;
                  case "diambil": $badgeClass = "dark"; break;
                }
              ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($item->nama_outlet) ?></td>
                  <td><?= !empty($item->tgl_bayar) ? $item->tgl_bayar : '-' ?></td>
                  <td><?= htmlspecialchars($item->nama_member) ?></td>
                  <td><span class="fw-bold"><?= htmlspecialchars($item->kode_invoice) ?></span></td>
                  <td><span class="badge bg-<?= $badgeClass ?>"><?= ucfirst($item->status) ?></span></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 10px 25px rgba(0,0,0,0.15);
  }
  .bg-gradient-primary {
    background: linear-gradient(135deg, #4e73df, #224abe);
  }
  .bg-gradient-success {
    background: linear-gradient(135deg, #1cc88a, #0f9d58);
  }
  .bg-gradient-warning {
    background: linear-gradient(135deg, #f6c23e, #f39c12);
  }
</style>

<style>
  .text-purple {
  color: #6f42c1 !important;   /* ubah warna text */
  fill: #6f42c1 !important;    /* paksa isi SVG jadi ungu */
  stroke: #6f42c1 !important;  /* kalau iconnya pakai garis */
 }
</style>

<style>
  .btn-purple {
    background: linear-gradient(45deg, #6f42c1, #9d6bff);
    color: #fff;
    border: none;
    transition: all 0.3s ease;
  }
  .btn-purple:hover {
    background: linear-gradient(45deg, #5a32a3, #854dff);
    transform: translateY(-2px);
    color: #fff;
  }
  .card-header.bg-gradient {
    background: linear-gradient(90deg, #6f42c1, #9d6bff);
    color: #fff;
    font-weight: bold;
  }
  table tbody tr:hover {
    background-color: #f3e9ff !important;
    transition: 0.2s;
  }
</style>

<?php else: ?>
  <script>
    alert('Tidak dapat mengakses halaman ini');
    window.location.href='../../pages/transaksi/index.php';
  </script>
<?php endif; ?>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>
