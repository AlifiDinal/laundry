<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../../config/connections.php';

$keyword = $_GET['keyword'] ?? '';

$qMember = "SELECT * FROM tb_member";
if ($keyword) {
    $safeKeyword = mysqli_real_escape_string($connect, $keyword);
    $qMember .= " WHERE name LIKE '%$safeKeyword%' 
                  OR alamat LIKE '%$safeKeyword%' 
                  OR tlp LIKE '%$safeKeyword%'";
}

$resultMember = mysqli_query($connect, $qMember) or die(mysqli_error($connect));

if ($_SESSION['role'] === 'admin'):
?>


<div class="container-fluid">
  <div class="page-inner">

    <!-- Judul Halaman -->
    <div class="text-center py-5">
      <h2 class="fw-bold mb-2 mt-4 text-dark display-5">
        <i class="bi bi-people-fill me-2 text-purple"></i> Data Member
      </h2>
      <h5 class="text-muted">Kelola data member / pelanggan outlet dengan mudah</h5>
    </div>

    <!-- Card -->
    <div class="card shadow-lg border-0 rounded-4">
       <div class="card-header bg-gradient d-flex justify-content-between align-items-center p-3">
          <a href="./create.php" class="btn btn-purple fw-bold d-flex align-items-center gap-2 rounded-pill px-3">
            <i class="bi bi-plus-circle"></i> Tambah Member
          </a>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table id="dataTable" class="table table-hover align-middle text-center">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Kelamin</th>
                <th>No Telepon</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              while ($item = $resultMember->fetch_object()):
              ?>
                <tr>
                  <td><?= $no ?></td>
                  <td class="fw-semibold"><?= htmlspecialchars($item->name) ?></td>
                  <td><?= htmlspecialchars($item->alamat) ?></td>
                  <td>
                    <?php 
                      $gender = strtoupper(trim($item->jenis_kelamin)); // pastikan uppercase tanpa spasi
                      if ($gender === 'L') {
                        $badgeClass = 'bg-primary text-white'; // Biru
                      } elseif ($gender === 'P') {
                        $badgeClass = 'bg-purple text-white';  // Ungu
                      } else {
                        $badgeClass = 'bg-secondary text-white'; // Default abu-abu kalau datanya aneh
                      }
                    ?>
                    <span class="badge <?= $badgeClass ?> px-3 py-2">
                      <?= $gender ?>
                    </span>
                  </td>
                  <td><?= htmlspecialchars($item->tlp) ?></td>
                  <td>
                   <a href="./edit.php?id=<?= $item->id ?>" 
                       class="btn btn-sm btn-outline-warning me-1 shadow-sm">
                      <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="../../actions/member/destroy.php?id=<?= $item->id ?>"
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
  window.location.href='../../pages/transaksi/index.php';
</script>
<?php endif; ?>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>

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
  .badge.bg-info {
    background-color: #0dcaf0 !important;
  }
</style>

<style>
  .bg-purple {
    background-color: #6f42c1 !important; /* Ungu Bootstrap-style */
  }
</style>
