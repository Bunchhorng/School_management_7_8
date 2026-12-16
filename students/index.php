
<?php
// Authentication (enable when ready)
// require_once __DIR__ . '/includes/auth_check.php';

// Header: HTML, Bootstrap CSS, Bootstrap Icons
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

        <!-- Scrollable Content -->
        
<main class="flex-grow-1 overflow-auto bg-body-tertiary p-3 p-md-4">

    <!-- Page Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Student List</h3>
            <p class="text-body-secondary mb-0">
                Manage and view student information.
            </p>
        </div>

        <a href="/../php_7_8_workspace/school_management/students/create.php" class="btn btn-primary rounded-3 px-4">
            <i class="bi bi-person-plus me-2"></i>
            Add Student
        </a>
    </div>

    <!-- Student Table Card -->
    <div class="card border-0 shadow-sm rounded-4">

        <!-- Card Header -->
        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h5 class="fw-bold mb-1">All Students</h5>
                    <small class="text-body-secondary">
                        Total 5 students
                    </small>
                </div>

                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                    <i class="bi bi-mortarboard me-1"></i>
                    Academic Year 2026–2027
                </span>
            </div>
        </div>

        <!-- Table -->
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">#</th>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Gender</th>
                            <th>Class</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <!-- Student 1 -->
                        <tr>
                            <td class="ps-4">1</td>
                            <td>STU001</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-person-circle fs-4 text-primary"></i>
                                    <span class="fw-semibold">Sok Dara</span>
                                </div>
                            </td>
                            <td>Male</td>
                            <td>Grade 10A</td>
                            <td>012 345 678</td>
                            <td>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                    Active
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Student 2 -->
                        <tr>
                            <td class="ps-4">2</td>
                            <td>STU002</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-person-circle fs-4 text-primary"></i>
                                    <span class="fw-semibold">Chan Sopheak</span>
                                </div>
                            </td>
                            <td>Female</td>
                            <td>Grade 11B</td>
                            <td>098 765 432</td>
                            <td>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                    Active
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Student 3 -->
                        <tr>
                            <td class="ps-4">3</td>
                            <td>STU003</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-person-circle fs-4 text-primary"></i>
                                    <span class="fw-semibold">Lim Vanna</span>
                                </div>
                            </td>
                            <td>Male</td>
                            <td>Grade 12A</td>
                            <td>011 234 567</td>
                            <td>
                                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-2">
                                    Inactive
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Student 4 -->
                        <tr>
                            <td class="ps-4">4</td>
                            <td>STU004</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-person-circle fs-4 text-primary"></i>
                                    <span class="fw-semibold">Kim Sreyneang</span>
                                </div>
                            </td>
                            <td>Female</td>
                            <td>Grade 10B</td>
                            <td>096 123 456</td>
                            <td>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                    Active
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Student 5 -->
                        <tr>
                            <td class="ps-4">5</td>
                            <td>STU005</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-person-circle fs-4 text-primary"></i>
                                    <span class="fw-semibold">Heng Rithy</span>
                                </div>
                            </td>
                            <td>Male</td>
                            <td>Grade 11A</td>
                            <td>097 654 321</td>
                            <td>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                    Active
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

        </div>

        <!-- Table Footer -->
        <div class="card-footer bg-white border-0 p-4">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-body-secondary">
                    Showing 1 to 5 of 5 students
                </small>

                <nav aria-label="Student list pagination">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                            <span class="page-link">Previous</span>
                        </li>
                        <li class="page-item active">
                            <span class="page-link">1</span>
                        </li>
                        <li class="page-item disabled">
                            <span class="page-link">Next</span>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

    </div>

</main>


    </div>

</div>

