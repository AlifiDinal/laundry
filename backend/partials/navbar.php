
      <div class="main-panel">
        <div class="main-header">
          <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
              <a href="index.html" class="logo">
                <img
                  src="../../templates_admin/assets/img/kaiadmin/logo_light.svg"
                  alt="navbar brand"
                  class="navbar-brand"
                  height="20"
                />
              </a>
              <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                  <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                  <i class="gg-menu-left"></i>
                </button>
              </div>
              <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
              </button>
            </div>
            <!-- End Logo Header -->
          </div>
          <!-- Navbar Header -->
          <nav
            class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom"
          >
            <div class="container-fluid">
             

              <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                <li class="nav-item topbar-user dropdown hidden-caret">
                  <a
                    class="dropdown-toggle profile-pic"
                    data-bs-toggle="dropdown"
                    href="#"
                    aria-expanded="false"
                  >
                    <div class="avatar-sm">
                      <img
                        src="../../templates_admin/assets/img/profile2.png"
                        alt="..."
                        class="avatar-img rounded-circle"
                      />
                    </div>
                    <span class="profile-username">
                      <span class="fw-bold"><?= $_SESSION['role'] ?></span>
                    </span>
                  </a>
                 <ul class="dropdown-menu dropdown-user animated fadeIn p-2" style="min-width: 200px;">
                    <li class="d-flex align-items-center p-2 border-bottom">
                      <!-- Avatar lebih kecil -->
                      <div class="avatar me-2">
                        <img
                          src="../../templates_admin/assets/img/profile2.png"
                          alt="image profile"
                          class="rounded-circle"
                          width="40" height="40"
                        />
                      </div>
                      <!-- Username -->
                      <div class="u-text">
                        <span class="fw-semibold"><?= $_SESSION['nama'] ?></span>
                        <div class="small text-muted">Online</div>
                      </div>
                    </li>

                    <!-- Menu tambahan -->
                    <li><a class="dropdown-item" href="#">Profile</a></li>
                </ul>

                </li>
              </ul>
            </div>
          </nav>
          <!-- End Navbar -->
        </div>