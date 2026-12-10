    <?php include __DIR__ . '/../includes/header.php'; ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary px-4"
     style="height: 76px;">

    <div class="container-fluid px-0">

        <!-- Left: Page Title -->
        <div class="d-flex align-items-center gap-3">
            <div>
                <h5 class="mb-0 fw-bold text-white">
                    Dashboard
                </h5>
                <small class="text-secondary">
                    Welcome back, Administrator
                </small>
            </div>
        </div>

        <!-- Right: Navbar Actions -->
        <div class="d-flex align-items-center gap-4 ms-auto">

            <!-- Search -->
            <div class="input-group d-none d-lg-flex"
                 style="width: 260px;">
                <span class="input-group-text bg-dark border-secondary text-secondary">
                    <i class="bi bi-search"></i>
                </span>
                <input type="search"
                       class="form-control bg-dark text-white border-secondary"
                       placeholder="Search..."
                       aria-label="Search">
            </div>

            <!-- Notifications -->
            <div class="dropdown">
                <a href="#"
                   class="text-white position-relative"
                   data-bs-toggle="dropdown"
                   aria-label="Notifications">
                    <i class="bi bi-bell fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        3
                    </span>
                </a>

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow">
                    <li>
                        <h6 class="dropdown-header">Notifications</h6>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            New student registered
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            Attendance updated
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            New report available
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Divider -->
            <div class="vr bg-secondary d-none d-md-block"></div>

            <!-- Admin Profile -->
            <div class="dropdown">
                <a href="#"
                   class="d-flex align-items-center gap-2 text-white text-decoration-none dropdown-toggle"
                   data-bs-toggle="dropdown">

                    <img src="https://github.com/mdo.png"
                         width="38"
                         height="38"
                         class="rounded-circle"
                         alt="Admin">

                    <div class="d-none d-md-block">
                        <strong class="d-block small">
                            Admin User
                        </strong>
                        <small class="text-secondary">
                            Administrator
                        </small>
                    </div>
                </a>

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow">
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-person me-2"></i>
                            Profile
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-gear me-2"></i>
                            Settings
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="#">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Sign out
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</nav>
