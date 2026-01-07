<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar static-top shadow">

    <a class="navbar-brand d-flex align-items-center ml-3" href="/home">
        <img src="{{ app_details()->app_logo }}" alt="logo" height="50px" class="me-2">
        <h4 class="m-0 text-secondary fw-bolder home-nav-app-name">{{ app_details()->app_name }}</h4>
    </a>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">

        <!-- Nav Item - Home -->
        <li class="nav-item home-nav-item">
            <a class="nav-link" href="/home"><span class="nav-home {{ $_page == 'home' ? 'active' : '' }}">HOME</span></a>
        </li>
        <li class="nav-item home-nav-item">
            <a class="nav-link" href="/menu"><span class="nav-home {{ $_page == 'menu' ? 'active' : '' }}">MENU</span></a>
        </li>
        @if(isset($user->type) && $user->type === 'USER') 
        <li class="nav-item home-nav-item">
            <a class="nav-link" href="/cart"><span class="nav-home {{ $_page == 'cart' ? 'active' : '' }}">CART</span></a>
        </li>
        @endif

        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                @if(isset($user))
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ $user->name }}</span>
                <img class="img-profile rounded-circle" src="{{ $user->image }}">
                @else
                <span class="fs-3 mr-2">
                    <i class="fa-solid fa-bars"></i>
                </span>
                @endif
            </a>
            <!-- Dropdown - User Information -->
            <ul class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="userDropdown">
                @if(isset($user))
                <!-- <li><a class="dropdown-item" href="/profile">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Profile
                </a></li> -->
                <li><a class="dropdown-item" href="/dashboard">
                    <i class="fas fa-tachometer-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Dashboard
                </a></li>
                <li><a class="dropdown-item home-nav-item" href="/home">
                    <i class="fas fa-circle fa-sm fa-fw mr-2 text-gray-400"></i>
                    Home
                </a></li>
                <li><a class="dropdown-item home-nav-item" href="/menu">
                    <i class="fas fa-circle fa-sm fa-fw mr-2 text-gray-400"></i>
                    Menu
                </a></li>
                @if($user->type === 'USER') 
                <li><a class="dropdown-item home-nav-item" href="/cart">
                    <i class="fas fa-circle fa-sm fa-fw mr-2 text-gray-400"></i>
                    Cart
                </a></li>
                @endif
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#" id="logoutBtn">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a></li>
                @else
                <!-- Nav items for guests -->
                <li><a class="dropdown-item home-nav-item" href="/home">
                    <i class="fas fa-circle fa-sm fa-fw mr-2 text-gray-400"></i>
                    Home
                </a></li>
                <li><a class="dropdown-item home-nav-item" href="/menu">
                    <i class="fas fa-circle fa-sm fa-fw mr-2 text-gray-400"></i>
                    Menu
                </a></li>
                <li><a class="dropdown-item home-nav-item" href="/cart">
                    <i class="fas fa-circle fa-sm fa-fw mr-2 text-gray-400"></i>
                    Cart
                </a></li>
                <li><a class="dropdown-item" href="/login">
                    <i class="fas fa-right-to-bracket fa-sm fa-fw mr-2 text-gray-400"></i>
                    Login
                </a></li>
                <li><a class="dropdown-item" href="/register">
                    <i class="fas fa-address-card fa-sm fa-fw mr-2 text-gray-400"></i>
                    Signup
                </a></li>
                @endif
            </ul>
        </li>

    </ul>

</nav>
<!-- End of Topbar -->
