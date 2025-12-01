<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../../config/connections.php';

// Ambil keyword dari GET
$keyword = $_GET['keyword'] ?? '';
$safeKeyword = mysqli_real_escape_string($connect, $keyword);

// Query outlet + filter pencarian
$qOutlet = "SELECT * FROM tb_outlet";
if (!empty($keyword)) {
    $qOutlet .= " WHERE nama LIKE '%$safeKeyword%' 
                  OR alamat LIKE '%$safeKeyword%' 
                  OR tlp LIKE '%$safeKeyword%'";
}

$resultOutlet = mysqli_query($connect, $qOutlet) or die(mysqli_error($connect));

if ($_SESSION['role'] === 'admin'):
?>

<div class="container-fluid">
  <div class="page-inner">

    <!-- Judul Halaman -->
    <div class="text-center py-5">
      <h2 class="fw-bold mb-2 mt-4 text-dark display-5">
        <i class="bi bi-shop text-purple me-2"></i> Halaman Outlet
      </h2>
      <h5 class="text-muted">Daftar cabang / toko laundry yang terdaftar</h5>
    </div>

    <!-- Card -->
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-header bg-gradient d-flex justify-content-between align-items-center p-3">
          <a href="./create.php" class="btn btn-purple fw-bold d-flex align-items-center gap-2 rounded-pill px-3">
            <i class="bi bi-plus-circle"></i> Tambah Outlet
          </a>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table id="dataTable" class="table table-hover align-middle text-center">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Nama Outlet</th>
                <th>No Telepon</th>
                <th>Alamat</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              if (mysqli_num_rows($resultOutlet) > 0):
                while ($item = $resultOutlet->fetch_object()):
              ?>
                <tr>
                  <td><?= $no ?></td>
                  <td>
                    <span class="badge bg-info text-dark px-3 py-2">
                      <?= htmlspecialchars($item->nama) ?>
                    </span>
                  </td>
                  <td><?= htmlspecialchars($item->tlp) ?></td>
                  <td class="fw-semibold"><?= htmlspecialchars($item->alamat) ?></td>
                  <td>
                   <a href="./edit.php?id=<?= $item->id ?>" 
                       class="btn btn-sm btn-outline-warning me-1 shadow-sm">
                      <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="../../actions/outlet/destroy.php?id=<?= $item->id ?>"
                       class="btn btn-sm btn-outline-danger shadow-sm"
                       onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                      <i class="bi bi-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php
                $no++;
                endwhile;
              else:
              ?>
                <tr>
                  <td colspan="5" class="text-center text-muted">Tidak ada data ditemukan</td>
                </tr>
              <?php endif; ?>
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

<!-- Custom Style -->
<style>
  .btn-purple {
    background: linear-gradient(135deg, #6f42c1, #9d6bff);
    color: #fff;
    border-radius: 10px;
    transition: all 0.3s ease;
  }
  .btn-purple:hover {
    background: linear-gradient(135deg, #5a32a3, #854dff);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
  }
  .text-purple {
    color: #6f42c1;
  }
  .table-hover tbody tr:hover {
    background-color: #f9f3ff !important;
    transition: 0.3s;
  }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>
