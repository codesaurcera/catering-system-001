<!-- Sidebar -->
<ul class="navbar-nav side_bg sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/">
        <div class="sidebar-brand-icon ">
          <img src="{{ app_details()->app_logo }}" alt='logo' height="50px" class="me-2">
        </div>
        <div class="sidebar-brand-text mx-3">{{ app_details()->app_name}}</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">
    <li class="nav-item ">
        <a class="nav-link" href="/my-orders">
          <i class="fas fa-solid fa-receipt"></i>
            <span>My Orders</span></a>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-lg border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->