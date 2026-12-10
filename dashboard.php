
<?php
// Authentication (enable when ready)
// require_once __DIR__ . '/includes/auth_check.php';

// Header: HTML, Bootstrap CSS, Bootstrap Icons
require_once __DIR__ . '/includes/header.php';
?>

<!-- Dashboard Layout -->
<div class="d-flex vh-100 overflow-hidden">

    <!-- Sidebar -->
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <!-- Main Area -->
    <div class="d-flex flex-column flex-grow-1 overflow-hidden">

        <!-- Navbar -->
        <div class="sticky-top flex-shrink-0">
            <?php include __DIR__ . '/includes/navbar.php'; ?>
        </div>

        <!-- Scrollable Content -->
        <main class="flex-grow-1 overflow-auto bg-body-tertiary p-3 p-md-4">

            <div class="container-fluid">

                <!-- Page Header -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div>
                        <h3 class="fw-bold mb-1">
                            Dashboard Overview
                        </h3>

                        <p class="text-body-secondary mb-0">
                            Welcome to your School Management System.
                        </p>
                    </div>

                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                        <i class="bi bi-mortarboard me-1"></i>
                        School Dashboard
                    </span>
                </div>

                <!-- Dashboard Statistics -->
                <div class="row g-4 mb-4">

                    <!-- Students -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-body-secondary">
                                        Total Students
                                    </span>
                                    <i class="bi bi-people-fill fs-3 text-primary"></i>
                                </div>

                                <h2 class="fw-bold mb-0">1,250</h2>
                            </div>
                        </div>
                    </div>

                    <!-- Teachers -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-body-secondary">
                                        Total Teachers
                                    </span>
                                    <i class="bi bi-person-workspace fs-3 text-success"></i>
                                </div>

                                <h2 class="fw-bold mb-0">65</h2>
                            </div>
                        </div>
                    </div>

                    <!-- Classes -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-body-secondary">
                                        Total Classes
                                    </span>
                                    <i class="bi bi-journal-bookmark-fill fs-3 text-info"></i>
                                </div>

                                <h2 class="fw-bold mb-0">32</h2>
                            </div>
                        </div>
                    </div>

                    <!-- Attendance -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-body-secondary">
                                        Attendance Today
                                    </span>
                                    <i class="bi bi-calendar-check fs-3 text-warning"></i>
                                </div>

                                <h2 class="fw-bold mb-0">95%</h2>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Recent Students -->
                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-header bg-white border-0 p-4">
                        <h5 class="fw-bold mb-0">
                            Recent Students
                        </h5>
                    </div>

                    <div class="card-body p-0">

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">

                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4 py-3">Student ID</th>
                                        <th>Full Name</th>
                                        <th>Class</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td class="ps-4">STU001</td>
                                        <td>Sok Dara</td>
                                        <td>Grade 10A</td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success">
                                                Active
                                            </span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="ps-4">STU002</td>
                                        <td>Chan Sopheak</td>
                                        <td>Grade 11B</td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success">
                                                Active
                                            </span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="ps-4">STU003</td>
                                        <td>Lim Vanna</td>
                                        <td>Grade 12A</td>
                                        <td>
                                            <span class="badge bg-warning-subtle text-warning-emphasis">
                                                Inactive
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>

            </div>

        </main>

    </div>

</div>

