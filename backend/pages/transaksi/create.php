<?php
  include '../../partials/header.php';
  include '../../partials/sidebar.php';
  include '../../partials/navbar.php';

  if (in_array($_SESSION['role'], ['admin', 'kasir'])):

  // === Generate kode invoice tanpa tanggal ===
function generateInvoice($connect)
{
    $prefix = "INV";
    $q = mysqli_query($connect, "SELECT MAX(kode_invoice) AS max_inv FROM tb_transaksi");
    $row = mysqli_fetch_assoc($q);
    $last = $row['max_inv'];

    if ($last) {
        // Ambil nomor terakhir setelah "INV"
        $lastNumber = intval(substr($last, 3));
        $next = $lastNumber + 1;
    } else {
        $next = 1;
    }

    return $prefix . str_pad($next, 3, "0", STR_PAD_LEFT);
}

$kode_invoice = generateInvoice($connect);

?>

  <div class="container">
    <div class="page-inner">

      <!-- Judul Halaman -->
      <div class="text-center py-5">
        <h2 class="fw-bold mb-2 mt-4 text-dark display-5">Tambah Data Transaksi</h2>
      </div>

      <!-- Form Tambah transaksi -->
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 rounded-top-4">
              <h5 class="mb-0 fw-bold text-dark">📝 Form Tambah Transaksi</h5>
            </div>
            <div class="card-body px-4 py-4">
              <form action="../../actions/transaksi/store.php" method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                      <label>Kode Invoice</label>
                      <input type="text" name="kode_invoice"
                          value="<?= $kode_invoice ?>"
                          class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                      <label for="id_outlet" class="form-label fw-bold">Pilih Outlet</label>
                      <select name="id_outlet" id="id_outlet" class="form-select" required>
                          <option value="">-- Pilih Outlet --</option>
                          <?php
                          $result = mysqli_query($connect, "SELECT id, nama FROM tb_outlet");
                          while ($row = mysqli_fetch_assoc($result)) {
                              echo "<option value='{$row['id']}'>{$row['nama']}</option>";
                          }
                          ?>
                      </select>
                    </div>

                    <!-- Member -->
                    <div class="mb-3">
                      <label for="id_member" class="form-label fw-semibold">Pilih Member</label>
                      <select name="id_member" id="id_member" class="form-select" required>
                          <option value="">-- Pilih Member --</option>
                          <?php
                          $result = mysqli_query($connect, "SELECT id, name FROM tb_member");
                          while ($row = mysqli_fetch_assoc($result)) {
                              echo "<option value='{$row['id']}'>{$row['name']}</option>";
                          }
                          ?>
                      </select>
                    </div>

                    <!-- Tanggal -->
                    <div class="mb-3">
                      <label for="tglInput" class="form-label fw-semibold">Tanggal</label>
                      <input type="date" name="tgl" class="form-control" id="tglInput" required>
                    </div>

                    <!-- Batas Waktu -->
                    <div class="mb-3">
                      <label for="batas_waktuInput" class="form-label fw-semibold">Batas Waktu</label>
                      <input type="date" name="batas_waktu" class="form-control" id="batas_waktuInput" required>
                    </div>

                    <!-- Tanggal Bayar -->
                    <div class="mb-3">
                      <label for="tgl_bayarInput" class="form-label fw-semibold">Tanggal Bayar</label>
                      <input type="datetime-local" name="tgl_bayar" class="form-control" id="tgl_bayarInput">
                    </div>

                    <!-- Biaya Tambahan -->
                    <div class="mb-3">
                      <label for="biaya_tambahanInput" class="form-label fw-semibold">Biaya Tambahan</label>
                      <input type="number" name="biaya_tambahan" class="form-control" id="biaya_tambahanInput" required>
                    </div>

                    <!-- Diskon -->
                    <div class="mb-3">
                      <label for="diskonInput" class="form-label fw-semibold">Diskon (%)</label>
                      <input type="number" step="0.01" name="diskon" class="form-control" id="diskonInput" required>
                    </div>

                    <!-- Pajak -->
                    <div class="mb-3">
                      <label for="pajakInput" class="form-label fw-semibold">Pajak (%)</label>
                      <input type="number" step="0.01" name="pajak" class="form-control" id="pajakInput" required>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                      <label for="status" class="form-label fw-bold">Status Paket</label>
                      <select name="status" id="status" class="form-select" required>
                          <option value="">-- Pilih Status --</option>
                          <option value="baru">Baru</option>
                          <option value="proses">Proses</option>
                          <option value="selesai">Selesai</option>
                          <option value="diambil">Diambil</option>
                      </select>
                    </div>

                    <!-- Dibayar -->
                    <div class="mb-3">
                      <label for="dibayar" class="form-label fw-bold">Pembayaran</label>
                      <select name="dibayar" id="dibayar" class="form-select" required>
                          <option value="">-- Pilih Pembayaran --</option>
                          <option value="dibayar">Dibayar</option>
                          <option value="belum_dibayar">Belum Dibayar</option>
                      </select>
                    </div>

                    <!-- User -->
                    <div class="mb-3">
                      <label for="id_user" class="form-label fw-semibold">Pilih User</label>
                      <select name="id_user" id="id_user" class="form-select" required>
                          <option value="">-- Pilih User --</option>
                          <?php
                          $result = mysqli_query($connect, "SELECT id, nama FROM tb_users");
                          while ($row = mysqli_fetch_assoc($result)) {
                              echo "<option value='{$row['id']}'>{$row['nama']}</option>";
                          }
                          ?>
                      </select>
                    </div>

                <div class="d-flex justify-content-between mt-4">
                  <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
                  <button type="submit" name="tombol" class="btn btn-purple px-4 fw-bold">+ Tambah</button>
                </div>

              </form>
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

   /* .btn-purple {
  background-color: red !important;
  color: white !important;
}                        */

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
