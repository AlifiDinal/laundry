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
        <h2 class="fw-bold mb-2 mt-4 text-dark display-5">Edit Data Member</h2>
      </div>

      <!-- Form Edit member -->
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 rounded-top-4">
              <h5 class="mb-0 fw-bold text-dark">📝 Form Edit Member</h5>
            </div>
            <div class="card-body px-4 py-4">
                <?php
                    include '../../actions/member/show.php';
                ?>
              <form action="../../actions/member/update.php?id=<?=$member->id?>" method="POST" enctype="multipart/form-data">


                 <div class="mb-3">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamain</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                    <option value="<?=$member->jenis_kelamin?>">-- Jenis Kelamain Anda --</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                    </select>
                 </div>

                <!-- Name -->
                <div class="mb-3">
                  <label for="nameInput" class="form-label fw-semibold">Nama</label>
                  <input type="text" name="name" class="form-control" id="nameInput" placeholder="Masukan nama anda..." required value="<?=$member->name?>">
                </div>

                <!-- Alamat -->
                <div class="mb-3">
                  <label for="alamatInput" class="form-label fw-semibold">Alamat</label>
                  <textarea name="alamat" id="alamatInput" class="form-control" placeholder="Masukan alamat anda..." rows="4" required><?=$member->alamat?></textarea>
                </div>

                <!-- No Telepon -->
                <div class="mb-3">
                  <label for="tlpInput" class="form-label fw-semibold">No Telepon</label>
                  <input type="text" name="tlp" class="form-control" id="tlpInput" placeholder="Masukan no telepon..." required value="<?=$member->tlp?>">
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
