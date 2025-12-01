<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

// Ambil keyword pencarian
$keyword = $_GET['keyword'] ?? '';
$safeKeyword = mysqli_real_escape_string($connect, $keyword);

// Query paket + outlet + filter search
$qPaket = "
    SELECT p.*, o.nama AS nama_outlet
    FROM tb_paket p
    LEFT JOIN tb_outlet o ON p.id_outlet = o.id
";

if (!empty($keyword)) {
    $qPaket .= " 
        WHERE p.nama_paket LIKE '%$safeKeyword%' 
        OR p.jenis LIKE '%$safeKeyword%' 
        OR o.nama LIKE '%$safeKeyword%'";
}

$resultPaket = mysqli_query($connect, $qPaket) or die(mysqli_error($connect));

if ($_SESSION['role'] === 'admin'):
?>

<div class="container-fluid">
  <div class="page-inner">

    <!-- Judul Halaman -->
    <div class="text-center py-5">
      <h2 class="fw-bold mb-2 mt-4 text-dark display-5">
        <i class="bi bi-box-seam text-purple me-2"></i> Halaman Paket
      </h2>
      <h5 class="text-muted">Daftar Paket & Pesanan Pelanggan</h5>
    </div>

    <!-- Card -->
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
      <div class="card-header bg-gradient d-flex justify-content-between align-items-center p-3">
        <a href="./create.php" class="btn btn-purple fw-bold d-flex align-items-center gap-2 rounded-pill px-3">
          <i class="bi bi-plus-circle"></i> Tambah Paket
        </a>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table id="dataTable" class="table table-hover align-middle text-center">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Outlet</th>
                <th>Jenis Paket</th>
                <th>Nama Paket</th>
                <th>Harga</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              if (mysqli_num_rows($resultPaket) > 0):
                while ($item = $resultPaket->fetch_object()):
              ?>
                  <tr>
                    <td><?= $no ?></td>
                    <td><span class="badge bg-info text-dark px-3 py-2"><?= htmlspecialchars($item->nama_outlet) ?></span></td>
                    <td><?= htmlspecialchars($item->jenis) ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($item->nama_paket) ?></td>
                    <td class="text-success fw-bold"><?= "Rp " . number_format($item->harga, 0, ',', '.') ?></td>
                    <td>
                      <a href="./edit.php?id=<?= $item->id ?>" 
                         class="btn btn-sm btn-outline-warning me-1 shadow-sm">
                        <i class="bi bi-pencil-square"></i>
                      </a>
                      <a href="../../actions/paket/destroy.php?id=<?= $item->id ?>"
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
                    <td colspan="6" class="text-center text-muted">Tidak ada data ditemukan</td>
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
  .text-purple {
    color: #6f42c1 !important;
    fill: #6f42c1 !important;
    stroke: #6f42c1 !important;
  }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>
