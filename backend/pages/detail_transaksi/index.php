<?php
  include '../../partials/header.php';
  include '../../partials/sidebar.php';
  include '../../partials/navbar.php';
  include '../../../config/connections.php';

  // Ambil id transaksi dari URL
  $id_transaksi = intval($_GET['id'] ?? 0);

  // Default keyword
  $keyword = trim($_GET['keyword'] ?? '');

  // Query dasar
  $qTransaksi = "
    SELECT 
        t.id AS id_detail,
        t.id_transaksi,
        p.nama_paket,
        t.qty,
        t.keterangan,
        (t.qty * p.harga) AS subtotal
    FROM tb_detail_transaksi t
    LEFT JOIN tb_paket p ON t.id_paket = p.id
  ";

  // Tambahkan kondisi dinamis
  $conditions = [];
  if ($id_transaksi > 0) {
    $conditions[] = "t.id_transaksi = $id_transaksi";
  }
  if (!empty($keyword)) {
    $safeKeyword = mysqli_real_escape_string($connect, $keyword);
    $conditions[] = "(p.nama_paket LIKE '%$safeKeyword%' OR t.keterangan LIKE '%$safeKeyword%')";
  }
  if (!empty($conditions)) {
    $qTransaksi .= " WHERE " . implode(" AND ", $conditions);
  }
  $qTransaksi .= " ORDER BY t.id DESC";

  $result = mysqli_query($connect, $qTransaksi);

  // Ambil info header transaksi
  $headerInfo = mysqli_fetch_assoc(mysqli_query(
    $connect,
    "SELECT o.tgl, m.name AS nama_member 
     FROM tb_transaksi o
     LEFT JOIN tb_member m ON o.id_member = m.id
     WHERE o.id = $id_transaksi"
  ));

  if (in_array($_SESSION['role'], ['admin', 'kasir', 'owner'])):
?>

<div class="container-fluid">
  <div class="page-inner">

    <!-- Judul Halaman -->
    <div class="text-center py-5">
         <h2 class="fw-bold mb-2 mt-4 text-dark display-5">
          <i class="bi bi-card-text text-purple me-2"></i> Halaman Detail
         </h2>
         <h5 class="text-muted">Informasi lengkap mengenai transaksi pelanggan</h5>
    </div>

    <!-- Info Transaksi -->
    <?php if ($headerInfo): ?>
    <div class="alert alert-light border rounded-3 shadow-sm mb-4 p-3">
      <div class="row">
        <div class="col-md-6">
          <strong>👤 Member:</strong> <?= htmlspecialchars($headerInfo['nama_member']) ?>
        </div>
        <div class="col-md-6 text-md-end">
          <strong>📅 Tanggal:</strong> <?= date('d M Y', strtotime($headerInfo['tgl'])) ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Card -->
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-gradient d-flex justify-content-between align-items-center p-3">
          <a href="./create.php" class="btn btn-purple fw-bold d-flex align-items-center gap-2 rounded-pill px-3">
            <i class="bi bi-plus-circle"></i> Tambah Detail
          </a>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#printModal">
              Print
            </button>
          </div>
        </div>

      <div class="card-body px-4 py-4">

        <!-- Tabel Utama -->
        <div class="table-responsive">
          <table id="dataTable" class="table table-hover align-middle text-center">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Paket</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Subtotal</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
            <?php
              $no = 1;
              if (mysqli_num_rows($result) > 0):
                while ($item = mysqli_fetch_object($result)):
            ?>
                <tr>
                  <td><?= $no ?></td>
                  <td><?= htmlspecialchars($item->nama_paket) ?></td>
                  <td><?= htmlspecialchars($item->qty) ?></td>
                  <td><?= htmlspecialchars($item->keterangan) ?></td>
                  <td class="text-success fw-bold"><?= "Rp " . number_format($item->subtotal, 0, ',', '.') ?></td>
                  <td>
                   <a href="./edit.php?id=<?= $item->id_detail ?>&id_transaksi=<?= $id_transaksi ?>" 
                       class="btn btn-sm btn-outline-warning me-1 shadow-sm">
                      <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="../../actions/detail_transaksi/destroy.php?id=<?= $item->id_detail ?>&id_transaksi=<?= $id_transaksi ?>"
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
                  <td colspan="6" class="text-muted">Data tidak ditemukan</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</div>

<!-- Modal Print -->
<div class="modal fade" id="printModal" tabindex="-1" aria-labelledby="printModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">📄 Cetak Detail Transaksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="printArea">
        <div class="text-center mb-3">
          <h4>Laundry App</h4>
          <p><strong>Detail Transaksi</strong></p>
        </div>
        <?php if ($headerInfo): ?>
        <p><strong>👤 Member:</strong> <?= htmlspecialchars($headerInfo['nama_member']) ?></p>
        <p><strong>📅 Tanggal:</strong> <?= date('d M Y', strtotime($headerInfo['tgl'])) ?></p>
        <?php endif; ?>
        <table class="table table-bordered align-middle text-center">
          <thead>
            <tr>
              <th>No</th>
              <th>Paket</th>
              <th>Jumlah</th>
              <th>Keterangan</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
          <?php
            mysqli_data_seek($result, 0);
            $no=1; $total=0;
            if (mysqli_num_rows($result) > 0):
              while ($item = mysqli_fetch_object($result)):
                $total += $item->subtotal;
          ?>
            <tr>
              <td><?= $no ?></td>
              <td><?= htmlspecialchars($item->nama_paket) ?></td>
              <td><?= htmlspecialchars($item->qty) ?></td>
              <td><?= htmlspecialchars($item->keterangan) ?></td>
              <td><?= "Rp " . number_format($item->subtotal, 0, ',', '.') ?></td>
            </tr>
          <?php $no++; endwhile; ?>
            <tr class="fw-bold">
              <td colspan="4" class="text-end">Total</td>
              <td class="text-success"><?= "Rp " . number_format($total, 0, ',', '.') ?></td>
            </tr>
          <?php else: ?>
            <tr><td colspan="5">Data tidak ditemukan</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <button class="btn btn-primary" onclick="printModalContent()">Print</button>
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

<?php
  include '../../partials/footer.php';
  include '../../partials/script.php';
?>

<!-- Script -->
<script>
  function printModalContent() {
    var printContents = document.getElementById("printArea").innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload();
  }
</script>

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
