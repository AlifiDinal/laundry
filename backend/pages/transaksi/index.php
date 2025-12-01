<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../../config/connections.php';

// Ambil keyword pencarian jika ada
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($connect, $_GET['keyword']) : '';

// Query transaksi dengan relasi outlet, member, user
$qtransaksi = "
  SELECT 
    t.id,
    t.kode_invoice,
    t.tgl_bayar,
    t.status,
    o.nama AS nama_outlet,
    m.name AS nama_member,
    u.nama AS nama_user
  FROM tb_transaksi t
  LEFT JOIN tb_outlet o ON t.id_outlet = o.id
  LEFT JOIN tb_member m ON t.id_member = m.id
  LEFT JOIN tb_users u ON t.id_user = u.id
  WHERE t.kode_invoice LIKE '%$keyword%' 
     OR o.nama LIKE '%$keyword%' 
     OR m.name LIKE '%$keyword%'
  ORDER BY t.id DESC
";

$resultTransaksi = mysqli_query($connect, $qtransaksi);
if (!$resultTransaksi) {
    die("Query Error: " . mysqli_error($connect) . " | SQL: " . $qtransaksi);
}

if (in_array($_SESSION['role'], ['admin', 'kasir'])):
?>

  <div class="container-fluid">
    <div class="page-inner">

       <div class="text-center py-5">
         <h2 class="fw-bold mb-2 mt-4 text-dark display-5">
          <i class="bi-cart-check text-purple me-2"></i> Halaman Transaksi
         </h2>
         <h5 class="text-muted">Daftar transaksi pelanggan</h5>
       </div>

      <!-- Card -->
      <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-gradient d-flex justify-content-between align-items-center p-3">
          <a href="./create.php" class="btn btn-purple fw-bold d-flex align-items-center gap-2 rounded-pill px-3">
            <i class="bi bi-plus-circle"></i> Tambah Transaksi
          </a>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table id="dataTable" class="table table-hover align-middle text-center">
              <thead class="table-light">
                <tr>
                  <th>No</th>
                  <th>Outlet</th>
                  <th>Tanggal Bayar</th>
                  <th>Member</th>
                  <th>Invoice</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 1;
                while ($item = $resultTransaksi->fetch_object()):
                    // Set warna badge sesuai status
                    $badgeClass = "secondary";
                    switch(strtolower($item->status)) {
                        case "baru": $badgeClass = "info  "; break;
                        case "proses": $badgeClass = "primary"; break;
                        case "selesai": $badgeClass = "success"; break;
                        case "diambil": $badgeClass = "dark"; break;
                    }
                ?>
                  <tr>
                    <td><?= $no ?></td>
                    <td><span class="badge bg-info text-dark px-3 py-2"><?= htmlspecialchars($item->nama_outlet) ?></span></td>
                    <td><?= !empty($item->tgl_bayar) ? date("d M Y", strtotime($item->tgl_bayar)) : '-' ?></td>
                    <td><?= htmlspecialchars($item->nama_member) ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($item->kode_invoice) ?></td>
                    <td><span class="badge bg-<?= $badgeClass ?> px-3 py-2"><?= ucfirst($item->status) ?></span></td>
                    <td>
                      <a  href="./detail.php?id=<?= $item->id ?>" 
                          class="btn btn-sm btn-outline-info me-1 shadow-sm">
                          <i class="bi bi-info-circle"></i>
                      </a>
                      <a href="../../actions/transaksi/destroy.php?id=<?= $item->id ?>"
                       class="btn btn-sm btn-outline-danger shadow-sm"
                       onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                      <i class="bi bi-trash"></i>
                    </a>
                    </td>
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
    window.location.href='../../pages/detail_transaksi/index.php';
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
</style>

<style>
  .text-purple {
  color: #6f42c1 !important;   /* ubah warna text */
  fill: #6f42c1 !important;    /* paksa isi SVG jadi ungu */
  stroke: #6f42c1 !important;  /* kalau iconnya pakai garis */
 }
</style>

<!-- Script untuk DataTables -->


<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>
