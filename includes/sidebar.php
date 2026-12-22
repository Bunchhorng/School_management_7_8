
<?php
include __DIR__ . '/../includes/header.php';
?>



<?php
// Include header.php in your main layout, not here,
// if your page already includes the shared header.
?>

<style>
    .school-sidebar {
        width: 280px;
        height: 100vh;
        position: sticky;
        top: 0;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #495057 #212529;
    }

    .school-sidebar .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 4px;
    }

    .school-sidebar .brand-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #0d6efd;
        border-radius: 11px;
        font-size: 22px;
    }

    .school-sidebar .brand-title {
        font-size: 16px;
        font-weight: 700;
    }

    .school-sidebar .brand-subtitle {
        color: #adb5bd;
        font-size: 11px;
    }

    .school-sidebar .menu-title {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1.4px;
        color: #939da7;
        padding: 0 12px;
        margin: 18px 0 10px;
    }

    .school-sidebar .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 14px;
        border-radius: 9px;
        font-size: 14px;
        color: #cbd5e1 !important;
        transition: all 0.2s ease;
    }

    .school-sidebar .nav-link i {
        font-size: 18px;
        width: 21px;
        text-align: center;
    }

    .school-sidebar .nav-link:hover {
        background: #343a40;
        color: #fff !important;
    }

    .school-sidebar .nav-link.active {
        background: #0d6efd;
        color: #fff !important;
        font-weight: 600;
    }

    .school-sidebar .profile-box {
        border-top: 1px solid #495057;
        padding-top: 18px;
    }

    .school-sidebar .profile-name {
        font-size: 13px;
        font-weight: 600;
    }

    .school-sidebar .profile-role {
        font-size: 11px;
        color: #adb5bd;
    }

    .school-sidebar .profile-toggle {
        min-width: 0;
    }

    .school-sidebar .profile-toggle::after {
        margin-left: auto;
    }
</style>

<aside class="school-sidebar d-flex flex-column flex-shrink-0 p-3 bg-dark text-white">

    <!-- School Logo -->
    <a href="home.php"
       class="sidebar-brand text-white text-decoration-none">

        <div class="brand-icon">
            <i class="bi bi-mortarboard-fill"></i>
        </div>

        <div>
            <div class="brand-title">School Management</div>
            <div class="brand-subtitle">Administration System</div>
        </div>
    </a>

    <hr class="border-secondary my-3">

    <!-- MAIN MENU -->
    <div class="menu-title">MAIN MENU</div>

    <ul class="nav nav-pills flex-column gap-1">

        <!-- Home -->
        <li class="nav-item">
            <a href="home.php" class="nav-link active">
                <i class="bi bi-house-door"></i>
                <span>Home</span>
            </a>
        </li>

        <!-- Dashboard -->
        <li class="nav-item">
            <a href="/php_7_8_workspace/school_management/dashboard.php" class="nav-link">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>

    </ul>

    <!-- SCHOOL MANAGEMENT -->
    <div class="menu-title">SCHOOL MANAGEMENT</div>

    <ul class="nav nav-pills flex-column gap-1">

        <!-- Students -->
        <li class="nav-item">
            <a href="/php_7_8_workspace/school_management/students/index.php" class="nav-link">
                <i class="bi bi-mortarboard"></i>
                <span>Students</span>
            </a>
        </li>

        <!-- Teachers -->
        <li class="nav-item">
            <a href="/php_7_8_workspace/school_management/teachers/index.php" class="nav-link">
                <i class="bi bi-person-badge"></i>
                <span>Teachers</span>
            </a>
        </li>

        <!-- Staff -->
        <li class="nav-item">
            <a href="staff.php" class="nav-link">
                <i class="bi bi-people"></i>
                <span>Staff Management</span>
            </a>
        </li>

        <!-- Classes -->
        <li class="nav-item">
            <a href="classes.php" class="nav-link">
                <i class="bi bi-journal-bookmark"></i>
                <span>Classes & Subjects</span>
            </a>
        </li>

        <!-- Attendance -->
        <li class="nav-item">
            <a href="attendance.php" class="nav-link">
                <i class="bi bi-calendar-check"></i>
                <span>Attendance</span>
            </a>
        </li>

        <!-- Exams -->
        <li class="nav-item">
            <a href="exams.php" class="nav-link">
                <i class="bi bi-file-earmark-text"></i>
                <span>Examinations</span>
            </a>
        </li>

        <!-- Timetable -->
        <li class="nav-item">
            <a href="timetable.php" class="nav-link">
                <i class="bi bi-calendar3"></i>
                <span>Timetable</span>
            </a>
        </li>

    </ul>

    <!-- ADMINISTRATION -->
    <div class="menu-title">ADMINISTRATION</div>

    <ul class="nav nav-pills flex-column gap-1">

        <!-- Fees -->
        <li class="nav-item">
            <a href="fees.php" class="nav-link">
                <i class="bi bi-cash-coin"></i>
                <span>Fees & Payments</span>
            </a>
        </li>

        <!-- Reports -->
        <li class="nav-item">
            <a href="reports.php" class="nav-link">
                <i class="bi bi-bar-chart"></i>
                <span>Reports</span>
            </a>
        </li>

        <!-- Announcements -->
        <li class="nav-item">
            <a href="announcements.php" class="nav-link">
                <i class="bi bi-megaphone"></i>
                <span>Announcements</span>
            </a>
        </li>

    </ul>

    <!-- Bottom Section -->
    <div class="mt-auto pt-3">

        <hr class="border-secondary">

        <!-- Settings -->
        <ul class="nav nav-pills flex-column gap-1 mb-3">

            <li class="nav-item">
                <a href="settings.php" class="nav-link">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="help.php" class="nav-link">
                    <i class="bi bi-question-circle"></i>
                    <span>Help & Support</span>
                </a>
            </li>

        </ul>

        <!-- Admin Profile -->
        <div class="profile-box dropdown">

            <a href="#"
               class="profile-toggle d-flex align-items-center gap-2 text-white text-decoration-none dropdown-toggle"
               data-bs-toggle="dropdown"
               aria-expanded="false">

                <img src="https://github.com/mdo.png"
                     alt="Admin Profile"
                     width="38"
                     height="38"
                     class="rounded-circle flex-shrink-0">

                <div class="flex-grow-1">
                    <div class="profile-name">Admin User</div>
                    <div class="profile-role">Administrator</div>
                </div>

            </a>

            <ul class="dropdown-menu dropdown-menu-dark shadow">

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

                <li>
                    <hr class="dropdown-divider">
                </li>

                <li>
                    <a class="dropdown-item text-danger" href="logout.php">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Sign Out
                    </a>
                </li>

            </ul>

        </div>

    </div>

</aside>
