<?php
  include '../../partials/header.php';
  include '../../partials/sidebar.php';
  include '../../partials/navbar.php';
  include '../../../config/connections.php';

  // Pastikan ada parameter id
  if (!isset($_GET['id'])) {
      echo "<script>alert('ID Transaksi tidak ditemukan!');window.location.href='index.php';</script>";
      exit;
  }

  $id = intval($_GET['id']);

  // Ambil data transaksi
  $query = "
    SELECT t.*, 
           o.nama AS nama_outlet, 
           m.name AS nama_member,
           u.nama AS nama_user
    FROM tb_transaksi t
    LEFT JOIN tb_outlet o ON t.id_outlet = o.id
    LEFT JOIN tb_member m ON t.id_member = m.id
    LEFT JOIN tb_users u ON t.id_user = u.id
    WHERE t.id = $id
  ";
  $result = mysqli_query($connect, $query);
  $transaksi = mysqli_fetch_assoc($result);

  if (!$transaksi) {
      echo "<script>alert('Data tidak ditemukan!');window.location.href='index.php';</script>";
      exit;
  }

  if (in_array($_SESSION['role'], ['admin', 'kasir'])):
?>

  <div class="container">
    <div class="page-inner">

      <!-- Judul Halaman -->
      <div class="text-center py-5">
        <h2 class="fw-bold mb-2 mt-4 text-dark display-5">Detail Transaksi</h2>
      </div>

      <!-- Card Detail -->
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 rounded-top-4">
              <h5 class="mb-0 fw-bold text-dark">📄 Informasi Transaksi</h5>
            </div>
            <div class="card-body px-4 py-4">

              <table class="table table-bordered">
                <tr>
                  <th width="30%">Outlet</th>
                  <td><?=htmlspecialchars($transaksi['nama_outlet'])?></td>
                </tr>
                <tr>
                  <th>Kode Invoice</th>
                  <td><?=htmlspecialchars($transaksi['kode_invoice'])?></td>
                </tr>
                <tr>
                  <th>Member</th>
                  <td><?=htmlspecialchars($transaksi['nama_member'])?></td>
                </tr>
                <tr>
                  <th>Tanggal</th>
                  <td><?=htmlspecialchars($transaksi['tgl'])?></td>
                </tr>
                <tr>
                  <th>Batas Waktu</th>
                  <td><?=htmlspecialchars($transaksi['batas_waktu'])?></td>
                </tr>
                <tr>
                  <th>Tanggal Bayar</th>
                  <td>
                    <?php if ($transaksi['dibayar'] == 'dibayar' && !empty($transaksi['tgl_bayar'])): ?>
                      <?= date('d M Y H:i', strtotime($transaksi['tgl_bayar'])) ?>
                    <?php else: ?>
                      -
                    <?php endif; ?>
                  </td>
                </tr>
                <tr>
                  <th>Biaya Tambahan</th>
                  <td><?=number_format($transaksi['biaya_tambahan'], 0, ',', '.')?></td>
                </tr>
                <tr>
                  <th>Diskon</th>
                  <td><?=$transaksi['diskon']?> %</td>
                </tr>
                <tr>
                  <th>Pajak</th>
                  <td><?=$transaksi['pajak']?> %</td>
                </tr>
                <tr>
                  <th>Status</th>
                  <td><span class="badge bg-primary"><?=ucfirst($transaksi['status'])?></span></td>
                </tr>
                <tr>
                  <th>Pembayaran</th>
                  <td>
                    <?php if ($transaksi['dibayar'] == 'dibayar'): ?>
                      <span class="badge bg-success">Dibayar</span>
                    <?php else: ?>
                      <span class="badge bg-danger">Belum Dibayar</span>
                    <?php endif; ?>
                  </td>
                </tr>
                <tr>
                  <th>User</th>
                  <td><?=htmlspecialchars($transaksi['nama_user'])?></td>
                </tr>
              </table>

              <div class="d-flex justify-content-between mt-4">
                <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
                <!-- <a href="edit.php?id=<?=$transaksi['id']?>" class="btn btn-purple">Edit Transaksi</a> -->
              </div>

            </div>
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

<style>
  .btn-purple {
    background-color: #6f42c1;
    color: #fff;
    border-radius: 8px;
    transition: 0.2s ease-in-out;
  } 
  .btn-purple:hover {
    background-color: #5a32a3;
    color: #fff;
  }
</style>

<?php
  include '../../partials/footer.php';
  include '../../partials/script.php';
?>
