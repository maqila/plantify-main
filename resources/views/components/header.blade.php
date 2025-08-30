<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars text-success"></i>
    </button>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-2">
        <h1 class="h3 mb-0 text-gray-800">{{ $slot }}</h1>
    </div>
    <!-- Right part of the navbar for username -->
    <ul class="navbar-nav ml-auto">
        <!-- Username -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" id="userDropdown" role="button"
               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600">{{ session('username') }}</span>
                <i class="fas fa-user-circle fa-lg"></i> <!-- Optional user icon -->
            </a>
        </li>
    </ul>
</nav>
<!-- End of Topbar -->