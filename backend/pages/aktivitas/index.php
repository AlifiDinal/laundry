<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../../config/connections.php';

// Ambil data aktivitas dengan join user
$qaktivitas = "SELECT a.*, u.nama, u.role 
    FROM aktivitas_users a
    LEFT JOIN tb_users u ON a.user_id = u.id
    ORDER BY a.created_at DESC
";
$resultAktivitas = mysqli_query($connect, $qaktivitas) or die(mysqli_error($connect));

if ($_SESSION['role'] === 'owner'):
?>

<div class="container-fluid">
  <div class="page-inner">

    <!-- Judul Halaman -->
    <div class="text-center py-5">
      <h2 class="fw-bold mb-2 mt-4 text-dark display-5">
        <i class="bi bi-people-fill me-2 text-purple"></i> Data Aktivitas
      </h2>
      <h5 class="text-muted">Riwayat login, aksi, dan aktivitas user</h5>
    </div>

    <!-- Card -->
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-header bg-gradient d-flex justify-content-between align-items-center p-3">
        <h5 class="mb-0 fw-bold text-white">Log Aktivitas User</h5>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table id="dataTable" class="table table-hover align-middle text-center">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>User</th>
                <th>Role</th>
                <th>IP Address</th>
                <th>User Agent</th>
                <th>Aktivitas</th>
                <th>Keterangan</th>
                <th>Waktu</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              while ($item = $resultAktivitas->fetch_object()):
              ?>
                <tr>
                  <td><?= $no ?></td>
                  <td class="fw-semibold"><?= htmlspecialchars($item->nama) ?></td>
                  <td>
                    <?php
                    $roleClass = 'secondary'; // default warna abu-abu
                    switch (strtolower($item->role)) {
                        case 'owner':
                            $roleClass = 'purple'; // custom ungu
                            break;
                        case 'kasir':
                            $roleClass = 'success'; // hijau
                            break;
                        case 'admin':
                            $roleClass = 'primary'; // biru
                            break;
                        case 'user':
                            $roleClass = 'dark'; // hitam/abu tua
                            break;
                    }
                    ?>
                    <span class="badge bg-<?= $roleClass ?>">
                        <?= htmlspecialchars($item->role) ?>
                    </span>
                  </td>
                  <td><?= htmlspecialchars($item->ip_address) ?></td>
                  <td class="text-truncate" style="max-width: 200px;"><?= htmlspecialchars($item->users_agent) ?></td>
                  <td><?= htmlspecialchars($item->aktivitas) ?></td>
                  <td><?= htmlspecialchars($item->keterangan) ?></td>
                  <td><?= date('d-m-Y H:i:s', strtotime($item->created_at)) ?></td>
                </tr>
              <?php
              $no++;
              endwhile;
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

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

<!-- Custom Style -->
<style>
  .bg-gradient {
    background: linear-gradient(90deg, #6f42c1, #9d6bff);
    color: #fff;
  }
  .table-hover tbody tr:hover {
    background-color: #f9f3ff !important;
    transition: 0.2s;
  }
  .text-purple {
    color: #6f42c1 !important;
  }
</style>

<style>
  .bg-purple {
    background-color: #6f42c1 !important;
    color: #fff;
  }
</style>

