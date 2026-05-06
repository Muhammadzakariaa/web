<!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link <?= (uri_string() == 'admin' || uri_string() == 'admin/home') ? '' : 'collapsed'; ?>" href="<?= base_url('admin/home') ?>">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link <?= (uri_string() == 'admin/master-kategori') ? '' : 'collapsed'; ?>" href="<?= base_url('admin/master-kategori') ?>">
          <i class="bi bi-list"></i>
          <span>Master Kategori</span>
        </a>
      </li><!-- End Master Kategori Nav -->

      <li class="nav-item">
        <a class="nav-link <?= (uri_string() == 'admin/master-tags') ? '' : 'collapsed'; ?>" href="<?= base_url('admin/master-tags') ?>">
          <i class="bi bi-tags"></i>
          <span>Master Tags</span>
        </a>
      </li><!-- End Master Tags Nav -->

      <li class="nav-item">
        <a class="nav-link <?= (uri_string() == 'admin/management-location') ? '' : 'collapsed'; ?>" href="<?= base_url('admin/management-location') ?>">
          <i class="bi bi-pin-map"></i>
          <span>Management Location</span>
        </a>
      </li><!-- End Management Location Nav -->

      <li class="nav-item">
        <a class="nav-link <?= (uri_string() == 'admin/moderasi-review') ? '' : 'collapsed'; ?>" href="<?= base_url('admin/moderasi-review') ?>">
          <i class="bi bi-chat-square-dots"></i>
          <span>Moderasi Review</span>
        </a>
      </li><!-- End Moderasi Review Nav -->

      <li class="nav-item">
        <a class="nav-link <?= (uri_string() == 'admin/management-user') ? '' : 'collapsed'; ?>" href="<?= base_url('admin/management-user') ?>">
          <i class="bi bi-people"></i>
          <span>Management User</span>
        </a>
      </li><!-- End Management User Nav -->

    </ul>

  </aside><!-- End Sidebar -->