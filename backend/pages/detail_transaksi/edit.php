<?php
  include '../../partials/header.php';
  include '../../partials/sidebar.php';
  include '../../partials/navbar.php';

  if (in_array($_SESSION['role'], ['admin', 'kasir', 'owner'])):
?>

  <div class="container">
    <div class="page-inner">

      <!-- Judul Halaman -->
      <div class="text-center py-5">
        <h2 class="fw-bold mb-2 mt-4 text-dark display-5">Edit Data Detail</h2>
      </div>

      <!-- Form Tambah detail_transaksi -->
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 rounded-top-4">
              <h5 class="mb-0 fw-bold text-dark">📝 Form Edit Detail</h5>
            </div>
            <div class="card-body px-4 py-4">
                <?php
                    include '../../actions/detail_transaksi/show.php';
                ?>
              <form action="../../actions/detail_transaksi/update.php?id=<?=$detail_transaksi->id?>" method="POST" enctype="multipart/form-data">

               <div class="mb-3">
                <label for="id_transaksi" class="form-label fw-bold">Pilih Transaksi</label>
                <select name="id_transaksi" id="id_transaksi" class="form-select" required>
                  <option value="<?=$detail_transaksi->id_transaksi?>">-- Pilih Transaksi --</option>
                  <?php
                  $result = mysqli_query($connect, "SELECT id FROM tb_transaksi");
                  while ($row = mysqli_fetch_assoc($result)) {
                      echo "<option value='{$row['id']}'>Transaksi #{$row['id']}</option>";
                  }
                  ?>
                </select>
              </div>

              <!-- Pilih Paket -->
              <div class="mb-3">
                <label for="id_paket" class="form-label fw-bold">Pilih Paket</label>
                <select name="id_paket" id="id_paket" class="form-select" required>
                  <option value="<?=$detail_transaksi->id_paket?>">-- Pilih Paket --</option>
                  <?php
                  $result = mysqli_query($connect, "SELECT id, nama_paket FROM tb_paket");
                  while ($row = mysqli_fetch_assoc($result)) {
                      echo "<option value='{$row['id']}'>{$row['nama_paket']}</option>";
                  }
                  ?>
                </select>
              </div>

              <!-- Jumlah -->
              <div class="mb-3">
                <label for="qty" class="form-label fw-bold">Jumlah</label>
                <input type="number" name="qty" id="qty" class="form-control" 
                       placeholder="Masukkan jumlah..." required min="1" value="<?=$detail_transaksi->qty?>">
              </div>

              <!-- Keterangan -->
              <div class="mb-3">
                <label for="keterangan" class="form-label fw-bold">Keterangan</label>
                <input type="text" name="keterangan" id="keterangan" class="form-control" 
                       placeholder="Masukkan keterangan..." value="<?=$detail_transaksi->keterangan?>">
              </div>

                <!-- Tombol -->
                <div class="d-flex justify-content-between mt-4"    >
                  <a href="./index.php" class="btn btn-outline-secondary px-4">Kembali</a>
                  <button type="submit" class="btn btn-purple px-4 fw-bold" name="tombol">
                    Edit
                  </button>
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
