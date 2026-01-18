<style>
  .user-img {
    position: absolute;
    height: 27px;
    width: 27px;
    object-fit: cover;
    left: -7%;
    top: -12%;
  }

  .btn-rounded {
    border-radius: 50px;
  }
</style>
<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-light bg-white shadow-sm border-b border-gray-200">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link text-gray-600 hover:text-billiard-green transition-colors duration-200" data-widget="pushmenu" href="#" role="button">
        <i class="fas fa-bars text-lg"></i>
      </a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="<?php echo base_url ?>" class="nav-link text-gray-700 font-medium hover:text-billiard-green transition-colors duration-200">
        <?php echo (!isMobileDevice()) ? $_settings->info('name') : $_settings->info('short_name'); ?> - Acceso Administrativo
      </a>
    </li>
  </ul>
  
  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <!-- User Dropdown Menu -->
    <li class="nav-item">
      <div class="dropdown">
        <button type="button" class="btn btn-light dropdown-toggle d-flex align-items-center px-3 py-2 rounded-lg border border-gray-200 hover:border-billiard-green hover:shadow-md transition-all duration-200" data-toggle="dropdown">
          <i class="fas fa-user-circle mr-2 text-lg text-gray-500"></i>
          <span class="font-medium text-gray-700">
            <?php echo ucwords($_settings->userdata('firstname') . ' ' . $_settings->userdata('lastname')) ?>
          </span>
          <span class="sr-only">Toggle Dropdown</span>
        </button>
        <div class="dropdown-menu dropdown-menu-right shadow-lg border-0 mt-2" style="min-width: 200px;">
          <a class="dropdown-item px-4 py-3 hover:bg-gray-50 transition-colors duration-200" href="<?php echo base_url . 'admin/?page=user' ?>">
            <i class="fas fa-user text-billiard-green mr-3"></i>
            <span class="text-gray-700">Mi Cuenta</span>
          </a>
          <div class="dropdown-divider border-gray-200"></div>
          <a class="dropdown-item px-4 py-3 hover:bg-red-50 transition-colors duration-200" href="<?php echo base_url . '/classes/Login.php?f=logout' ?>">
            <i class="fas fa-sign-out-alt text-red-500 mr-3"></i>
            <span class="text-red-600 font-medium">Cerrar Sesión</span>
          </a>
        </div>
      </div>
    </li>
  </ul>
</nav>
<!-- /.navbar -->