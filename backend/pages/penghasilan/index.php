<?php
include '../../partials/header.php';

// kasih variable halaman aktif
$activePage = 'penghasilan';

include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../../config/connections.php';

if ($_SESSION['role'] === 'owner'):
?>

<div class="container-fluid">
  <div class="page-inner">

    <div class="text-center py-5">
      <h2 class="fw-bold mb-2 mt-4 text-dark display-5">
        <i class="bi bi-house-door-fill text-purple me-2"></i>Tabel Penghasilan
      </h2>
      <h5 class="text-muted">Penghasilan Perbulan disetiap Toko</h5>
    </div>

    <!-- CARD CHART PENGHASILAN -->
    <div class="card shadow-sm border-0 rounded-4 mt-5">
      <div class="card-body">
        <h5 class="fw-bold text-dark mb-4">
          <i class="bi bi-bar-chart-line text-purple me-2"></i> Penghasilan Per Bulan (Per Outlet)
        </h5>
        <canvas id="chartPenghasilan" height="120"></canvas>
      </div>
    </div>

    <!-- TABEL DETAIL PENGHASILAN -->
    <div class="card shadow-sm border-0 rounded-4 mt-5">
      <div class="card-body">
        <h5 class="fw-bold text-dark mb-4">
          <i class="bi bi-table text-purple me-2"></i> Data Penghasilan
        </h5>
        <div class="table-responsive">
          <table id="dataTable" class="table table-hover align-middle text-center">
            <thead class="table-primary">
              <tr>
                <th>Bulan</th>
                <th>Outlet</th>
                <th>Total Penghasilan</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $qTable = "
                SELECT 
                  o.nama AS outlet,
                  DATE_FORMAT(t.tgl_bayar, '%Y-%m') AS bulan,
                  SUM(d.qty * p.harga) 
                    + SUM(t.biaya_tambahan) 
                    + SUM(t.pajak) 
                    - SUM(t.diskon) AS total
                FROM tb_transaksi t
                LEFT JOIN tb_outlet o ON t.id_outlet = o.id
                LEFT JOIN tb_detail_transaksi d ON t.id = d.id_transaksi
                LEFT JOIN tb_paket p ON d.id_paket = p.id
                WHERE t.status = 'diambil'
                GROUP BY o.nama, DATE_FORMAT(t.tgl_bayar, '%Y-%m')
                ORDER BY bulan ASC
              ";
              $resultTable = mysqli_query($connect, $qTable);
              while ($row = mysqli_fetch_assoc($resultTable)):
              ?>
                <tr>
                    <td><?= htmlspecialchars($row['bulan'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['outlet'] ?? '-') ?></td>
                    <td>Rp <?= number_format($row['total'] ?? 0, 0, ',', '.') ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<?php
// ==================== QUERY UNTUK CHART ====================
$qChart = "
  SELECT 
    o.nama AS outlet,
    DATE_FORMAT(t.tgl_bayar, '%Y-%m') AS bulan,
    SUM(d.qty * p.harga) 
      + SUM(t.biaya_tambahan) 
      + SUM(t.pajak) 
      - SUM(t.diskon) AS total
  FROM tb_transaksi t
  LEFT JOIN tb_outlet o ON t.id_outlet = o.id
  LEFT JOIN tb_detail_transaksi d ON t.id = d.id_transaksi
  LEFT JOIN tb_paket p ON d.id_paket = p.id
  WHERE t.status = 'diambil'
  GROUP BY o.nama, DATE_FORMAT(t.tgl_bayar, '%Y-%m')
  ORDER BY bulan ASC
";
$resultChart = mysqli_query($connect, $qChart);

$dataChart = [];
while ($row = mysqli_fetch_assoc($resultChart)) {
    $dataChart[$row['outlet']][$row['bulan']] = $row['total'];
}

// Ambil semua bulan unik
$bulanList = [];
foreach ($dataChart as $outlet => $bulanData) {
  foreach ($bulanData as $bulan => $nilai) {
    $bulanList[$bulan] = true;
  }
}
$bulanList = array_keys($bulanList);
sort($bulanList);

// Format datasets Chart.js
$datasets = [];
$colors = ["#4e73df","#1cc88a","#f6c23e","#e74a3b","#6f42c1"]; 
$i=0;

foreach ($dataChart as $outlet => $bulanData) {
    $values = [];
    foreach ($bulanList as $bulan) {
        $values[] = $bulanData[$bulan] ?? 0;
    }
    $datasets[] = [
        "label" => $outlet,
        "data" => $values,
        "backgroundColor" => $colors[$i % count($colors)],
        "borderColor" => $colors[$i % count($colors)],
        "borderWidth" => 2,
        "fill" => false,
        "tension" => 0.2,
        "pointRadius" => 5,
        "pointHoverRadius" => 7
    ];
    $i++;
}
?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('chartPenghasilan').getContext('2d');
  const chart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: <?= json_encode($bulanList) ?>,
      datasets: <?= json_encode($datasets) ?>
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'top' },
        tooltip: {
          mode: 'index',
          intersect: false,
          callbacks: {
            label: function(context) {
              let value = context.raw || 0;
              return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
            }
          }
        }
      },
      interaction: {
        mode: 'nearest',
        axis: 'x',
        intersect: false
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function(value) {
              return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
            }
          }
        }
      }
    }
  });
</script>

<style>
  .text-purple {
  color: #6f42c1 !important;   /* ubah warna text */
  fill: #6f42c1 !important;    /* paksa isi SVG jadi ungu */
  stroke: #6f42c1 !important;  /* kalau iconnya pakai garis */
 }
</style>

<?php endif; ?>
<?php include '../../partials/footer.php'; ?>
<?php include '../../partials/script.php'; ?>
