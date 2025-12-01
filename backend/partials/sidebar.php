
      <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" data-background-color="dark">
          <div class="sidebar-logo">
            <!-- Logo Header -->

              <div class="sidebar-logo text-center py-5">
                  <div class="bg-dark rounded-circle d-inline-flex justify-content-center align-items-center" 
                      style="width:100px; height:100px; overflow:hidden;">
                    <img src="../../templates_admin/assets/img/lauwndry.png" 
                        alt="Logo" 
                        style="width:100%; height:100%; object-fit:cover;">
                  </div>
                  <h6 class="mb-0 text-white mt-1">LAUNDRY MAWAR</h6>
             </div>

            <!-- End Logo Header -->
          </div>
          <div class="sidebar-wrapper scrollbar scrollbar-inner">
            <div class="sidebar-content">

            <?php
              function isActive($page) {
                  $currentDir = basename(dirname($_SERVER['PHP_SELF']));
                  return $currentDir === $page ? 'active' : '';
              }
            ?>
  
              <ul class="nav nav-secondary">
               <?php if ($_SESSION['role'] === 'admin'): ?>
                <li class="nav-item <?= isActive('dashboard') ?>">
                  <a href="../dashboard/index.php" class="d-flex align-items-center">
                    <i class="fas fa-home me-2"></i>
                    <p class="mb-0">Dashboard</p>
                  </a>
                </li>

                <li class="nav-item <?= isActive('outlet') ?>">
                  <a href="../outlet/index.php" class="d-flex align-items-center">
                    <i class="fas fa-store me-2"></i>
                    <p class="mb-0">Outlet</p>
                  </a>
                </li>

                <li class="nav-item <?= isActive('paket') ?>">
                  <a href="../paket/index.php" class="d-flex align-items-center">
                    <i class="fas fa-box-open me-2"></i>
                    <p class="mb-0">Paket</p>
                  </a>
                </li>

                <li class="nav-item <?= isActive('member') ?>">
                  <a href="../member/index.php" class="d-flex align-items-center">
                    <i class="fas fa-users me-2"></i>
                    <p class="mb-0">Member</p>
                  </a>
                </li>
               <?php endif; ?>

               <?php if (in_array($_SESSION['role'], ['admin','kasir'])): ?>

                 <li class="nav-item <?= isActive('transaksi') ?>">
                  <a href="../transaksi/index.php" class="d-flex align-items-center">
                    <i class="fas fa-shopping-cart me-2"></i>
                    <p class="mb-0">Transaksi</p>
                  </a>
                </li>
               <?php endif; ?>

               <?php if (in_array($_SESSION['role'], ['admin','kasir','owner'])): ?>

                <li class="nav-item <?= isActive('detail_transaksi') ?>">
                  <a href="../detail_transaksi/index.php" class="d-flex align-items-center">
                    <i class="fas fa-file-alt me-2"></i>
                    <p class="mb-0">Detail Transaksi</p>
                  </a>
                </li>
               <?php endif; ?>

                <?php if ($_SESSION['role'] === 'owner'): ?>
               <li class="nav-item <?= isActive('aktivitas') ?>">
                  <a href="../aktivitas/index.php" class="d-flex align-items-center">
                    <i class="fas fa-tasks me-2"></i>
                    <p class="mb-0">Aktivitas</p>
                  </a>
                </li>

                <li class="nav-item <?= isActive('penghasilan') ?>">
                  <a href="../penghasilan/index.php" class="d-flex align-items-center">
                    <i class="fas fa-money-bill-wave me-2"></i>
                    <p class="mb-0">Penghasilan</p>
                  </a>
                </li>
                <?php endif; ?>
              </ul>

               <div class="mt-auto p-3">
                   <a href="../../actions/auth/logout.php" class="btn btn-danger w-100 d-flex align-items-center justify-content-center">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                  </a>
               </div>
            </div>
          </div>  
        </div>  

        