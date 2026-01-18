<style>
  .sidebar a.nav-link.active {
    color: #fff !important
  }
</style>
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-navy elevation-4">
  <!-- Brand Logo -->
  <a href="<?php echo base_url ?>admin" class="brand-link bg-gradient-to-r from-billiard-green to-billiard-dark text-sm border-b border-gray-700 d-flex align-items-center">
    <i class="fas fa-bowling-ball text-yellow-400 mr-2 ml-3" style="font-size: 1.1rem; opacity: 0.9;"></i>
    <span class="brand-text font-weight-light text-white"><?php echo $_settings->info('short_name') ?></span>
  </a>
  
  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="clearfix"></div>
    
    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-compact nav-flat nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Dashboard -->
        <li class="nav-item">
          <a href="./" class="nav-link nav-home">
            <i class="nav-icon fas fa-tachometer-alt text-green-400"></i>
            <p class="text-gray-300">Dashboard</p>
          </a>
        </li>
        
        <?php 
        $user_type = $_settings->userdata('type');
        $user_perms = explode(',', $_settings->userdata('permissions') ?? '');
        function has_access($module, $type, $perms) {
          if($type == 1) return true; // Super Admin always has access
          return in_array($module, $perms);
        }
        ?>

        <?php if (has_access('sales/manage_sale', $user_type, $user_perms) || has_access('orders', $user_type, $user_perms)) : ?>
          <!-- Ventas Group -->
          <?php if (has_access('sales/manage_sale', $user_type, $user_perms)) : ?>
          <li class="nav-item">
            <a href="./?page=sales/manage_sale" class="nav-link nav-sales_manage_sale">
              <i class="nav-icon fas fa-cash-register text-blue-400"></i>
              <p class="text-gray-300">POS</p>
            </a>
          </li>
          <?php endif; ?>
          
          <?php if (has_access('orders', $user_type, $user_perms)) : ?>
          <li class="nav-item">
            <a href="./?page=orders" class="nav-link nav-orders">
              <i class="nav-icon fas fa-file-invoice text-purple-400"></i>
              <p class="text-gray-300">Facturas</p>
            </a>
          </li>
          <?php endif; ?>
        <?php endif; ?>
        
        <?php if ($user_type == 4) : ?>
          <!-- Cocina (Legacy check) -->
          <li class="nav-item">
            <a href="./?page=kitchen" class="nav-link nav-kitchen">
              <i class="nav-icon fas fa-utensils text-orange-400"></i>
              <p class="text-gray-300">Cocina</p>
            </a>
          </li>
        <?php endif; ?>
        
        <?php if (has_access('torneos', $user_type, $user_perms) || has_access('marcador', $user_type, $user_perms)) : ?>
          <!-- Billar Group -->
          <li class="nav-item">
            <a id="billarClub" class="nav-link nav-billarClub cursor-pointer">
              <i class="nav-icon fas fa-bowling-ball text-green-500"></i>
              <p class="text-gray-300">Billar</p>
            </a>
          </li>
          <?php if (has_access('torneos', $user_type, $user_perms)) : ?>
           <li class="nav-item">
            <a href="<?php echo base_url ?>admin/?page=torneos" class="nav-link nav-torneos">
              <i class="nav-icon fas fa-trophy text-yellow-500"></i>
              <p class="text-gray-300">Torneos</p>
            </a>
          </li>
          <?php endif; ?>
          <?php if (has_access('marcador', $user_type, $user_perms)) : ?>
          <li class="nav-item">
            <a href="<?php echo base_url ?>admin/?page=marcador" class="nav-link nav-marcador">
              <i class="nav-icon fas fa-th-large text-blue-500"></i>
              <p class="text-gray-300">Marcador</p>
            </a>
          </li>
          <?php endif; ?>
        <?php endif; ?>
        
        <?php if (has_access('categories', $user_type, $user_perms) || has_access('menus', $user_type, $user_perms) || has_access('purchases', $user_type, $user_perms) || has_access('suppliers', $user_type, $user_perms)) : ?>
          <!-- Products Header -->
          <li class="nav-header text-gray-500 text-xs uppercase tracking-wider px-4 py-2">Inventario</li>
          
          <?php if (has_access('categories', $user_type, $user_perms)) : ?>
          <li class="nav-item">
            <a href="./?page=categories" class="nav-link nav-categories">
              <i class="nav-icon fas fa-layer-group text-cyan-400"></i>
              <p class="text-gray-300">Categorías</p>
            </a>
          </li>
          <?php endif; ?>
          
          <?php if (has_access('menus', $user_type, $user_perms)) : ?>
          <li class="nav-item">
            <a href="./?page=menus" class="nav-link nav-menus">
              <i class="nav-icon fas fa-hamburger text-yellow-400"></i>
              <p class="text-gray-300">Productos</p>
            </a>
          </li>
          <?php endif; ?>

          <?php if (has_access('purchases', $user_type, $user_perms)) : ?>
          <li class="nav-item">
            <a href="./?page=purchases" class="nav-link nav-purchases">
              <i class="nav-icon fas fa-shopping-bag text-pink-400"></i>
              <p class="text-gray-300">Compras</p>
            </a>
          </li>
          <?php endif; ?>

          <?php if (has_access('suppliers', $user_type, $user_perms)) : ?>
          <li class="nav-item">
            <a href="./?page=suppliers" class="nav-link nav-suppliers">
              <i class="nav-icon fas fa-truck text-orange-400"></i>
              <p class="text-gray-300">Proveedores</p>
            </a>
          </li>
          <?php endif; ?>
        <?php endif; ?>

        <?php if (has_access('reports', $user_type, $user_perms) || has_access('reports/purchases', $user_type, $user_perms) || has_access('reports/general', $user_type, $user_perms) || has_access('reportsBillarClub', $user_type, $user_perms)) : ?>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-chart-line text-indigo-400"></i>
              <p class="text-gray-300">
                Reportes
                <i class="right fas fa-angle-left text-gray-400"></i>
              </p>
            </a>
            <ul class="nav nav-treeview" style="display: none;">
              <?php if (has_access('reports', $user_type, $user_perms)) : ?>
              <li class="nav-item">
                <a href="./?page=reports" class="nav-link tree-item nav-reports">
                  <i class="far fa-circle nav-icon text-gray-400"></i>
                  <p class="text-gray-400 text-sm">Reporte de Ventas</p>
                </a>
              </li>
              <?php endif; ?>

              <?php if (has_access('reports/purchases', $user_type, $user_perms)) : ?>
              <li class="nav-item">
                <a href="./?page=reports/purchases" class="nav-link tree-item nav-reports_purchases">
                  <i class="far fa-circle nav-icon text-gray-400"></i>
                  <p class="text-gray-400 text-sm">Reporte de Compras</p>
                </a>
              </li>
              <?php endif; ?>

              <?php if (has_access('reports/general', $user_type, $user_perms)) : ?>
              <li class="nav-item">
                <a href="./?page=reports/general" class="nav-link tree-item nav-reports_general">
                  <i class="far fa-circle nav-icon text-gray-400"></i>
                  <p class="text-gray-400 text-sm">Reporte General</p>
                </a>
              </li>
              <?php endif; ?>

              <?php if (has_access('reportsBillarClub', $user_type, $user_perms)) : ?>
              <li class="nav-item">
                <a href="./?page=reportsBillarClub" class="nav-link tree-item nav-reportsBillarClub">
                  <i class="far fa-circle nav-icon text-gray-400"></i>
                  <p class="text-gray-400 text-sm">Reporte Club Billar</p>
                </a>
              </li>
              <?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>
          
        <?php if (has_access('user/list', $user_type, $user_perms) || has_access('system_info', $user_type, $user_perms)) : ?>
          <!-- Configuración Header -->
          <li class="nav-header text-gray-500 text-xs uppercase tracking-wider px-4 py-2">Configuración</li>
          
          <?php if (has_access('user/list', $user_type, $user_perms)) : ?>
          <li class="nav-item">
            <a href="<?php echo base_url ?>admin/?page=user/list" class="nav-link nav-user_list">
              <i class="nav-icon fas fa-users-cog text-pink-400"></i>
              <p class="text-gray-300">Usuarios</p>
            </a>
          </li>
          <?php endif; ?>
          
          <?php if (has_access('system_info', $user_type, $user_perms)) : ?>
          <li class="nav-item">
            <a href="<?php echo base_url ?>admin/?page=system_info" class="nav-link nav-system_info">
              <i class="nav-icon fas fa-cog text-gray-400"></i>
              <p class="text-gray-300">Configuración</p>
            </a>
          </li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>

<script>
  $(document).ready(function() {
    var page = '<?php echo isset($_GET['page']) ? $_GET['page'] : 'home' ?>';
    page = page.replace(/\//g, '_');
    if ($('.nav-link.nav-' + page).length > 0) {
      $('.nav-link.nav-' + page).addClass('active')
      if ($('.nav-link.nav-' + page).hasClass('tree-item') == true) {
        $('.nav-link.nav-' + page).addClass('active')
        $('.nav-link.nav-' + page).closest('.nav-treeview').parent().addClass('menu-open')
      }
      if ($('.nav-link.nav-' + page).hasClass('nav-is-tree') == true) {
        $('.nav-link.nav-' + page).parent().addClass('menu-open')
      }
    }
    $('.nav-link.active').addClass('bg-gradient-to-r from-billiard-green to-billiard-dark')
    $('.main-sidebar .nav-link').each(function() {
      var text = $(this).text()
      $(this).attr('title', text)
    })
    $('#billarClub').on('click', function(e) {
        e.preventDefault();
        window.open('<?php echo base_url ?>billarclub/admin.php', '_blank');
    });
  })
</script>