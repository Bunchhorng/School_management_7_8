```php
<?php
// Authentication
require_once __DIR__ . '/../auth/auth_check.php';

// Header: Bootstrap CSS + Bootstrap Icons
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Dashboard Layout -->
<div class="d-flex vh-100 overflow-hidden">

    <!-- Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <!-- Main Area -->
    <div class="d-flex flex-column flex-grow-1 overflow-hidden">

        <!-- Navbar -->
        <div class="sticky-top flex-shrink-0">
            <?php include __DIR__ . '/../includes/navbar.php'; ?>
        </div>

        <!-- Main Content -->
        <main class="flex-grow-1 overflow-auto bg-body-tertiary p-3 p-md-4">

            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                <div>
                    <h3 class="fw-bold mb-1">Teacher Management</h3>
                    <p class="text-body-secondary mb-0">
                        Manage and view all teacher information.
                    </p>
                </div>

                <a href="create.php" class="btn btn-primary rounded-3 px-4">
                    <i class="bi bi-person-plus me-2"></i>
                    Add Teacher
                </a>

            </div>

            <!-- Statistics Cards -->
            <div class="row g-3 mb-4">

                <!-- Total Teachers -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-body-secondary mb-1">Total Teachers</p>
                                <h3 class="fw-bold mb-0">25</h3>
                                <small class="text-success">
                                    <i class="bi bi-people-fill me-1"></i>
                                    Registered teachers
                                </small>
                            </div>

                            <div class="bg-primary-subtle text-primary rounded-3 p-3">
                                <i class="bi bi-people-fill fs-4"></i>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Male Teachers -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-body-secondary mb-1">Male Teachers</p>
                                <h3 class="fw-bold mb-0">15</h3>
                                <small class="text-body-secondary">
                                    60% of total teachers
                                </small>
                            </div>

                            <div class="bg-info-subtle text-info rounded-3 p-3">
                                <i class="bi bi-person-fill fs-4"></i>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Female Teachers -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-body-secondary mb-1">Female Teachers</p>
                                <h3 class="fw-bold mb-0">10</h3>
                                <small class="text-body-secondary">
                                    40% of total teachers
                                </small>
                            </div>

                            <div class="bg-danger-subtle text-danger rounded-3 p-3">
                                <i class="bi bi-person-hearts fs-4"></i>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <!-- Teacher Table Card -->
            <div class="card border-0 shadow-sm rounded-4">

                <!-- Card Header -->
                <div class="card-header bg-body border-0 p-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <div>
                            <h5 class="fw-bold mb-1">Teacher List</h5>
                            <small class="text-body-secondary">
                                Academic Year 2026–2027
                            </small>
                        </div>

                        <!-- Search -->
                        <div class="input-group" style="max-width: 280px;">

                            <span class="input-group-text bg-body border-end-0">
                                <i class="bi bi-search"></i>
                            </span>

                            <input type="text"
                                   class="form-control border-start-0"
                                   placeholder="Search teacher...">

                        </div>

                    </div>

                </div>

                <!-- Table -->
                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3">#</th>
                                    <th>Teacher Name</th>
                                    <th>Email</th>
                                    <th>Gender</th>
                                    <th>Phone</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                <!-- Teacher 1 -->
                                <tr>
                                    <td class="ps-4">1</td>

                                    <td>
                                        <div class="d-flex align-items-center gap-2">

                                            <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center"
                                                 style="width:40px;height:40px;">
                                                <i class="bi bi-person-fill fs-5"></i>
                                            </div>

                                            <div>
                                                <div class="fw-semibold">Dara Sok</div>
                                                <small class="text-body-secondary">TCH-001</small>
                                            </div>

                                        </div>
                                    </td>

                                    <td>dara@gmail.com</td>
                                    <td>Male</td>
                                    <td>012 345 678</td>
                                    <td>Mathematics</td>

                                    <td>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3">
                                            Active
                                        </span>
                                    </td>

                                    <td class="text-end pe-4">
                                        <a href="update.php?id=1" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <button type="button" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Teacher 2 -->
                                <tr>
                                    <td class="ps-4">2</td>

                                    <td>
                                        <div class="d-flex align-items-center gap-2">

                                            <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center"
                                                 style="width:40px;height:40px;">
                                                <i class="bi bi-person-fill fs-5"></i>
                                            </div>

                                            <div>
                                                <div class="fw-semibold">Srey Mom</div>
                                                <small class="text-body-secondary">TCH-002</small>
                                            </div>

                                        </div>
                                    </td>

                                    <td>sreymom@gmail.com</td>
                                    <td>Female</td>
                                    <td>096 456 789</td>
                                    <td>English</td>

                                    <td>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3">
                                            Active
                                        </span>
                                    </td>

                                    <td class="text-end pe-4">
                                        <a href="update.php?id=2" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <button type="button" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Teacher 3 -->
                                <tr>
                                    <td class="ps-4">3</td>

                                    <td>
                                        <div class="d-flex align-items-center gap-2">

                                            <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center"
                                                 style="width:40px;height:40px;">
                                                <i class="bi bi-person-fill fs-5"></i>
                                            </div>

                                            <div>
                                                <div class="fw-semibold">Vicheka Lim</div>
                                                <small class="text-body-secondary">TCH-003</small>
                                            </div>

                                        </div>
                                    </td>

                                    <td>vicheka@gmail.com</td>
                                    <td>Male</td>
                                    <td>010 222 333</td>
                                    <td>Computer Science</td>

                                    <td>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3">
                                            Active
                                        </span>
                                    </td>

                                    <td class="text-end pe-4">
                                        <a href="update.php?id=3" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <button type="button" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Teacher 4 -->
                                <tr>
                                    <td class="ps-4">4</td>

                                    <td>
                                        <div class="d-flex align-items-center gap-2">

                                            <div class="rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center"
                                                 style="width:40px;height:40px;">
                                                <i class="bi bi-person-fill fs-5"></i>
                                            </div>

                                            <div>
                                                <div class="fw-semibold">Sophea Chan</div>
                                                <small class="text-body-secondary">TCH-004</small>
                                            </div>

                                        </div>
                                    </td>

                                    <td>sophea@gmail.com</td>
                                    <td>Female</td>
                                    <td>088 555 666</td>
                                    <td>Physics</td>

                                    <td>
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">
                                            Inactive
                                        </span>
                                    </td>

                                    <td class="text-end pe-4">
                                        <a href="update.php?id=4" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <button type="button" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Teacher 5 -->
                                <tr>
                                    <td class="ps-4">5</td>

                                    <td>
                                        <div class="d-flex align-items-center gap-2">

                                            <div class="rounded-circle bg-info-subtle text-info d-flex align-items-center justify-content-center"
                                                 style="width:40px;height:40px;">
                                                <i class="bi bi-person-fill fs-5"></i>
                                            </div>

                                            <div>
                                                <div class="fw-semibold">Bopha Heng</div>
                                                <small class="text-body-secondary">TCH-005</small>
                                            </div>

                                        </div>
                                    </td>

                                    <td>bopha@gmail.com</td>
                                    <td>Female</td>
                                    <td>097 888 999</td>
                                    <td>Biology</td>

                                    <td>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3">
                                            Active
                                        </span>
                                    </td>

                                    <td class="text-end pe-4">
                                        <a href="update.php?id=5" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <button type="button" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

                <!-- Table Footer -->
                <div class="card-footer bg-body border-0 p-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <small class="text-body-secondary">
                            Showing 1 to 5 of 25 teachers
                        </small>

                        <nav aria-label="Teacher list pagination">

                            <ul class="pagination pagination-sm mb-0">

                                <li class="page-item disabled">
                                    <a class="page-link">Previous</a>
                                </li>

                                <li class="page-item active">
                                    <a class="page-link">1</a>
                                </li>

                                <li class="page-item">
                                    <a class="page-link" href="#">2</a>
                                </li>

                                <li class="page-item">
                                    <a class="page-link" href="#">3</a>
                                </li>

                                <li class="page-item">
                                    <a class="page-link" href="#">Next</a>
                                </li>

                            </ul>

                        </nav>

                    </div>

                </div>

            </div>

        </main>

    </div>

</div>
```