<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="/" class="brand-link">
    <img src="{{ asset('adminlte') }}/dist/img/AdminLTELogo.png" alt="Logo"
         class="brand-image img-circle elevation-3" style="opacity:.8">
    <span class="brand-text font-weight-light">PERPUSTAKAAN</span>
  </a>
  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="{{ asset('adminlte') }}/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User">
      </div>
      <div class="info"><a href="/" class="d-block">Admin Perpustakaan</a></div>
    </div>
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
        <li class="nav-item">
          <a href="/buku" class="nav-link {{ ($slug == 'buku') ? 'active' : '' }}">
            <i class="nav-icon fas fa-book"></i>
            <p>Data Buku</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside>