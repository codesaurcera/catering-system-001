<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow-sm">

<!-- Sidebar Toggle (Topbar) -->
<button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
    <i class="fa fa-bars"></i>
</button>

<!-- Topbar Navbar -->
<ul class="navbar-nav ml-auto">

    <!-- Nav Item - Alerts -->
    
    <!-- Nav Item - Messages -->
    @if($user->type == 'USER')
    <li class="nav-item ">
        <a class="nav-link " href="/cart" >
            <i class="fa-solid fa-cart-shopping"></i>
            <span class="badge badge-danger badge-counter" id="cart_notif_badge">{{cart_flag()}}</span>
        </a>
    </li>
    @endif

    <div class="topbar-divider d-none d-sm-block"></div>

    <!-- Nav Item - User Information -->
    <li class="nav-item dropdown no-arrow">
        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ $user->name }}</span>
            <img class="img-profile rounded-circle" src="{{ $user->image }}">
        </a>
        <!-- Dropdown - User Information -->
        <ul class="dropdown-menu dropdown-menu-end shadow animated--grow-in"
            aria-labelledby="userDropdown">
            <li><a class="dropdown-item" href="/home">
                <i class="fas fa-store fa-sm fa-fw mr-2 text-gray-400"></i>
                Home
            </a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#" id="logoutBtn">
                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                Logout
            </a></li>
        </ul>
    </li>


</ul>

</nav>
<!-- End of Topbar -->