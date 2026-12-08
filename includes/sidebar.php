
<?php
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-shrink-0 p-3 bg-dark text-white vh-100"
     style="width: 280px;">

    <!-- Logo -->
    <a href="/" class="d-flex align-items-center mb-4 text-white text-decoration-none">
        <span class="fs-4 fw-bold">School Management</span>
    </a>

    <hr class="border-secondary">

    <!-- Navigation -->
    <ul class="nav nav-pills flex-column mb-auto gap-2">

        <li class="nav-item">
            <a href="#" class="nav-link active text-white">
                <i class="bi bi-house-door me-2"></i>
                Home
            </a>
        </li>

        <li>
            <a href="#" class="nav-link text-white">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="#" class="nav-link text-white">
                <i class="bi bi-cart3 me-2"></i>
                Orders
                <span class="badge bg-primary ms-auto">5</span>
            </a>
        </li>

        <li>
            <a href="#" class="nav-link text-white">
                <i class="bi bi-box-seam me-2"></i>
                Products
            </a>
        </li>

        <li>
            <a href="#" class="nav-link text-white">
                <i class="bi bi-people me-2"></i>
                Customers
            </a>
        </li>

        <li>
            <a href="#" class="nav-link text-white">
                <i class="bi bi-bar-chart me-2"></i>
                Reports
            </a>
        </li>

    </ul>

    <hr class="border-secondary">

    <!-- Settings -->
    <ul class="nav nav-pills flex-column mb-3">
        <li>
            <a href="#" class="nav-link text-white">
                <i class="bi bi-gear me-2"></i>
                Settings
            </a>
        </li>
    </ul>

    <!-- User Profile -->
    <div class="dropdown">
        <a href="#"
           class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
           data-bs-toggle="dropdown">

            <img src="https://github.com/mdo.png"
                 width="38"
                 height="38"
                 class="rounded-circle me-2"
                 alt="User">

            <div>
                <strong>Admin User</strong>
                <small class="d-block text-secondary">Administrator</small>
            </div>
        </a>

        <ul class="dropdown-menu dropdown-menu-dark shadow">
            <li><a class="dropdown-item" href="#">Profile</a></li>
            <li><a class="dropdown-item" href="#">Settings</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="#">Sign out</a></li>
        </ul>
    </div>

</div>
