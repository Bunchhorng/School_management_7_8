<?php include __DIR__ . '/../includes/header.php'; ?>


<?php
// The shared header.php should be included once
// in your main layout, not in navbar.php.

// Set these variables in your page before including navbar.php.
$pageTitle = $pageTitle ?? 'Dashboard';
$pageSubtitle = $pageSubtitle ?? 'School Administration Overview';

$adminName = $_SESSION['admin_name'] ?? 'Admin User';
$adminRole = $_SESSION['admin_role'] ?? 'Administrator';
?>

<style>
    .school-navbar {
        min-height: 76px;
        background: #212529 !important;
        border-bottom: 1px solid #495057;
        padding: 12px 25px;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .school-navbar .nav-page-title {
        font-size: 18px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 4px;
    }

    .school-navbar .nav-page-subtitle {
        font-size: 12px;
        color: #adb5bd;
        margin: 0;
    }

    .school-navbar .nav-search {
        width: 240px;
    }

    .school-navbar .nav-search .input-group-text,
    .school-navbar .nav-search .form-control {
        background: #2b3035;
        border-color: #495057;
        color: #ffffff;
    }

    .school-navbar .nav-search .form-control {
        font-size: 13px;
        box-shadow: none;
    }

    .school-navbar .nav-search .form-control::placeholder {
        color: #9ca3af;
    }

    .school-navbar .nav-search .form-control:focus {
        border-color: #0d6efd;
    }

    .school-navbar .navbar-action {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #d1d5db;
        background: transparent;
        border: none;
        border-radius: 10px;
        position: relative;
        font-size: 19px;
        transition: 0.2s;
    }

    .school-navbar .navbar-action:hover {
        background: #343a40;
        color: #ffffff;
    }

    .school-navbar .notification-count {
        position: absolute;
        top: 0;
        right: 0;
        font-size: 9px;
        min-width: 17px;
        height: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dc3545;
        color: white;
        border-radius: 50%;
    }

    .school-navbar .school-year {
        color: #adb5bd;
        font-size: 12px;
        border: 1px solid #495057;
        border-radius: 8px;
        padding: 9px 12px;
        white-space: nowrap;
    }

    .school-navbar .nav-profile {
        display: flex;
        align-items: center;
        gap: 10px;
        color: white;
        padding: 4px 8px;
        border-radius: 10px;
        transition: 0.2s;
    }

    .school-navbar .nav-profile:hover {
        background: #343a40;
    }

    .school-navbar .profile-avatar {
        width: 38px;
        height: 38px;
        object-fit: cover;
        border: 2px solid #0d6efd;
        border-radius: 50%;
    }

    .school-navbar .profile-name {
        font-size: 13px;
        font-weight: 600;
    }

    .school-navbar .profile-role {
        font-size: 11px;
        color: #adb5bd;
    }

    .school-navbar .dropdown-menu {
        border: 1px solid #495057;
        border-radius: 12px;
        padding: 8px;
        min-width: 220px;
    }

    .school-navbar .dropdown-item {
        padding: 10px 12px;
        border-radius: 7px;
        font-size: 13px;
    }

    @media (max-width: 1100px) {
        .school-navbar .nav-search {
            width: 180px;
        }

        .school-navbar .school-year {
            display: none;
        }
    }

    @media (max-width: 768px) {
        .school-navbar {
            padding: 12px 15px;
        }

        .school-navbar .nav-search,
        .school-navbar .profile-details {
            display: none;
        }

        .school-navbar .nav-page-title {
            font-size: 16px;
        }
    }
</style>

<nav class="navbar navbar-dark school-navbar">

    <div class="container-fluid px-0 d-flex align-items-center justify-content-between flex-nowrap gap-2">

        <!-- LEFT: PAGE INFORMATION -->
        <div class="d-flex align-items-center gap-3">

            <div>
                <h5 class="nav-page-title">
                    <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
                </h5>

                <p class="nav-page-subtitle">
                    <?= htmlspecialchars($pageSubtitle, ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>

        </div>

        <!-- RIGHT: NAVIGATION ACTIONS -->
        <div class="d-flex align-items-center gap-2 gap-lg-3 ms-auto">

            <!-- Academic Year -->
            <div class="school-year">
                <i class="bi bi-calendar3 me-2"></i>
                2026 - 2027
            </div>

            <!-- SEARCH -->
            <form class="nav-search d-none d-lg-block"
                  role="search"
                  action="search.php"
                  method="GET">

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="search"
                           name="q"
                           class="form-control"
                           placeholder="Search students, teachers..."
                           aria-label="Search school records"
                           required>
                </div>

            </form>

            <!-- NOTIFICATIONS -->
            <div class="dropdown">

                <button class="navbar-action"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        aria-label="Notifications">

                    <i class="bi bi-bell"></i>
                    <span class="notification-count">3</span>

                </button>

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow">

                    <li>
                        <h6 class="dropdown-header">
                            Recent Notifications
                        </h6>
                    </li>

                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-person-plus text-info me-2"></i>
                            New student registered
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-calendar-check text-success me-2"></i>
                            Attendance updated
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-file-earmark-text text-warning me-2"></i>
                            New report available
                        </a>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <a class="dropdown-item text-center text-primary"
                           href="notifications.php">
                            View All Notifications
                        </a>
                    </li>

                </ul>

            </div>

            <!-- VERTICAL SEPARATOR -->
            <div class="vr bg-secondary mx-1 d-none d-md-block"></div>

            <!-- ADMIN PROFILE -->
            <div class="dropdown">

                <a href="#"
                   class="nav-profile text-decoration-none dropdown-toggle"
                   data-bs-toggle="dropdown"
                   aria-expanded="false">

                    <img src="https://github.com/mdo.png"
                         class="profile-avatar"
                         alt="Admin Profile">

                    <div class="profile-details d-none d-md-block">

                        <div class="profile-name">
                            <?= htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') ?>
                        </div>

                        <div class="profile-role">
                            <?= htmlspecialchars($adminRole, ENT_QUOTES, 'UTF-8') ?>
                        </div>

                    </div>

                </a>

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow">

                    <li>
                        <div class="dropdown-header">
                            Signed in as
                            <strong class="d-block text-white mt-1">
                                <?= htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') ?>
                            </strong>
                        </div>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <a class="dropdown-item" href="profile.php">
                            <i class="bi bi-person me-2"></i>
                            My Profile
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="settings.php">
                            <i class="bi bi-gear me-2"></i>
                            Settings
                        </a>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <a class="dropdown-item text-danger" href="/php_7_8_workspace/school_management/auth/logout.php">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Sign Out
                        </a>
                    </li>

                </ul>

            </div>

        </div>
    </div>
</nav>
