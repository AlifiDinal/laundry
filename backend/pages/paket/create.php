<?php
  include '../../partials/header.php';
  include '../../partials/sidebar.php';
  include '../../partials/navbar.php';

  if ($_SESSION['role'] === 'admin'):
?>

  <div class="container">
    <div class="page-inner">

      <!-- Judul Halaman -->
      <div class="text-center py-5">
        <h2 class="fw-bold mb-2 mt-4 text-dark display-5">Tambah Data Paket</h2>
      </div>

      <!-- Form Tambah Paket -->
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 rounded-top-4">
              <h5 class="mb-0 fw-bold text-dark">📝 Form Tambah Paket</h5>
            </div>
            <div class="card-body px-4 py-4">
              <form action="../../actions/paket/store.php" method="POST">

                <!-- Outlet -->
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

                <!-- Jenis -->
                <div class="mb-3">
                  <label for="jenis" class="form-label fw-bold">Jenis Paket</label>
                  <select name="jenis" id="jenis" class="form-select" required>
                      <option value="">-- Pilih Jenis --</option>
                      <option value="kiloan">Kiloan</option>
                      <option value="selimut">Selimut</option>
                      <option value="bed_cover">Bed Cover</option>
                      <option value="kaos">Kaos</option>
                      <option value="lain">Lain-lain</option>
                  </select>
                </div>

                <!-- Nama Paket -->
                <div class="mb-3">
                  <label for="nama_paket" class="form-label fw-bold">Nama Paket</label>
                  <input type="text" name="nama_paket" id="nama_paket" class="form-control" 
                         placeholder="Masukkan nama paket..." required>
                </div>

                <!-- Harga -->
                <div class="mb-3">
                  <label for="harga" class="form-label fw-bold">Harga</label>
                  <input type="text" name="harga" id="harga" class="form-control" 
                         placeholder="Masukkan harga paket..." required>
                </div>

                <!-- Tombol -->
                <div class="d-flex justify-content-between">
                  <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
                  <button type="submit" name="tombol" class="btn btn-purple">+ Tambah</button>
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
    window.location.href='../../pages/transaksi/index.php';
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
