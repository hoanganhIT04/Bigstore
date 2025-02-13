<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="{{ asset('/admin/dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('/admin/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Admin</a>
        </div>
      </div>
      
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item menu-open">
            
            <li class="nav-item">
                <a href="{{ url('/admin/dashboard') }}" class="nav-link">
                <i class="nav-icon fas fa-th"></i>
                <p>
                    Dashboard
                </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/admin/customers') }}" class="nav-link">
                <i class="fa fa-users"></i>
                <p>
                    Customers
                </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/admin/categories') }}" class="nav-link">
                <i class="fa fa-list"></i>
                <p>
                    Categories
                </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/admin/orders') }}" class="nav-link">
                <i class="fa fa-wallet"></i>
                <p>
                    Orders
                </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/admin/sliders') }}" class="nav-link">
                <i class="fa fa-image"></i>
                <p>
                    Sliders
                </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/admin/faqs') }}" class="nav-link">
                <i class="fa fa-question"></i>
                <p>
                    Faqs
                </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/admin/abouts') }}" class="nav-link">
                <i class="fa fa-info"></i>
                <p>
                    Abouts
                </p>
                </a>
            </li>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>