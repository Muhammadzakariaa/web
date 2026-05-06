<!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link <?= (uri_string() == 'kontributor' || uri_string() == 'kontributor/home') ? '' : 'collapsed'; ?>" href="<?= base_url('kontributor/home') ?>">
          <i class="bi bi-grid"></i>
          <span>Home</span>
        </a>
      </li><!-- End Home Nav -->

      <li class="nav-item">
        <a class="nav-link <?= (uri_string() == 'kontributor/jelajah') ? '' : 'collapsed'; ?>" href="<?= base_url('kontributor/jelajah') ?>">
          <i class="bi bi-receipt"></i>
          <span>Jelajah</span>
        </a>
      </li><!-- End Jelajah Nav -->

      <li class="nav-item">
        <a class="nav-link <?= (uri_string() == 'kontributor/review') ? '' : 'collapsed'; ?>" href="<?= base_url('kontributor/review') ?>">
          <i class="bi bi-star"></i>
          <span>Review</span>
        </a>
      </li><!-- End Review Nav -->

      <li class="nav-item">
        <a class="nav-link <?= (uri_string() == 'kontributor/favorit') ? '' : 'collapsed'; ?>" href="<?= base_url('kontributor/favorit') ?>">
          <i class="bi bi-heart"></i>
          <span>Favorit</span>
        </a>
      </li><!-- End Favorit Nav -->

    </ul>

  </aside><!-- End Sidebar -->