<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

if ($_SESSION['role'] === 'admin'):

    // ambil id paket dari URL
    $id = (int) $_GET['id'];
    $qPaket = mysqli_query($connect, "SELECT * FROM tb_paket WHERE id = '$id'");
    if (mysqli_num_rows($qPaket) == 0) {
        echo "<script>alert('Data tidak ditemukan!'); window.location.href='index.php';</script>";
        exit;
    }
    $paket = mysqli_fetch_object($qPaket);
?>
  <div class="container">
    <div class="page-inner">

      <!-- Judul Halaman -->
      <div class="text-center py-5">
        <h2 class="fw-bold mb-2 mt-4 text-dark display-5">Edit Data Paket</h2>
      </div>

      <!-- Form Edit Paket -->
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 rounded-top-4">
              <h5 class="mb-0 fw-bold text-dark">✏️ Form Edit Paket</h5>
            </div>
            <div class="card-body px-4 py-4">
              <form action="../../actions/paket/update.php?id=<?=$paket->id?>" method="POST">
                  <div class="mb-3">
                    <label for="id_outlet" class="form-label fw-bold">Outlet</label>
                    <select name="id_outlet" id="id_outlet" class="form-select" required>
                        <option value="">-- Pilih Outlet --</option>
                        <?php
                        $result = mysqli_query($connect, "SELECT id, nama FROM tb_outlet");
                        while ($row = mysqli_fetch_assoc($result)) {
                            $selected = ($row['id'] == $paket->id_outlet) ? 'selected' : '';
                            echo "<option value='{$row['id']}' $selected>{$row['nama']}</option>";
                        }
                        ?>
                    </select>
                  </div>

                  <!-- Jenis Paket -->
                  <div class="mb-3">
                    <label for="jenis" class="form-label fw-bold">Jenis Paket</label>
                    <select name="jenis" id="jenis" class="form-select" required>
                        <option value="">-- Jenis Paket --</option>
                        <option value="kiloan"    <?=($paket->jenis=='kiloan'?'selected':'')?>>Kiloan</option>
                        <option value="selimut"   <?=($paket->jenis=='selimut'?'selected':'')?>>Selimut</option>
                        <option value="bed_cover" <?=($paket->jenis=='bed_cover'?'selected':'')?>>Bed Cover</option>
                        <option value="kaos"      <?=($paket->jenis=='kaos'?'selected':'')?>>Kaos</option>
                        <option value="lain"      <?=($paket->jenis=='lain'?'selected':'')?>>Lain-lain</option>
                    </select>
                  </div>

                  <!-- Nama Paket -->
                  <div class="mb-3">
                    <label for="nama_paket" class="form-label fw-bold">Nama Paket</label>
                    <input type="text" name="nama_paket" id="nama_paket" class="form-control"
                          value="<?= htmlspecialchars($paket->nama_paket) ?>" required>
                  </div>

                  <!-- Harga -->
                  <div class="mb-3">
                    <label for="harga" class="form-label fw-bold">Harga</label>
                    <input type="text" name="harga" id="harga" class="form-control"
                          value="<?= number_format($paket->harga,0,',','.') ?>" required>
                  </div>

                  <!-- Tombol -->
                  <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
                    <button type="submit" name="tombol" class="btn btn-purple">Update</button>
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
