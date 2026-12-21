
<?php
// Authentication (enable when ready)
require_once __DIR__ . '/../auth/auth_check.php';

// Header: HTML, Bootstrap CSS, Bootstrap Icons
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';



$conn = connect_db();

$sql = "SELECT * FROM students ORDER BY id DESC";

$students = mysqli_query($conn, $sql);
mysqli_fetch_assoc($students);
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
            <th>Full Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Created At</th>
            <th class="text-end pe-4">Actions</th>
        </tr>
    </thead>

    <tbody>

            <!-- use foreach loop -->
            <?php foreach($students as $student): ?> 
                <tr>
                    <td class="ps-4">
                        <?= $student['id']; ?>
                    </td>

                    <td>
                        <div class="d-flex align-items-center gap-2">

                            <i class="bi bi-person-circle fs-4 text-primary"></i>

                            <span class="fw-semibold">
                                <?= htmlspecialchars($student['name']); ?>
                            </span>

                        </div>
                    </td>

                    <td><?= $student['age']; ?></td>

                    <td><?= htmlspecialchars(ucfirst($student['gender'])); ?></td>

                    <td><?= htmlspecialchars($student['phone'] ?? ''); ?></td>

                    <td><?= htmlspecialchars($student['address'] ?? ''); ?></td>

                    <td><?= $student['created_at']; ?></td>

                    <td class="text-end pe-4">

                        <!-- Edit -->
                        <a href="update.php?id=<?= $student['id']; ?>"
                           class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <!-- Delete -->
                        <form action="delete.php" method="POST" class="d-inline"
                        onsubmit="return confirm('Are you sure to delete <?php echo $student['name']?> ?')">

                            <input type="hidden"
                                name="id"
                                value="<?= $student['id']; ?>">

                            <button type="submit"
                                    class="btn btn-sm btn-outline-danger">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>
                </tr>

            <?php endforeach; ?> 


            <!-- user while loop -->
            <?php //while ($student = mysqli_fetch_assoc($students)): ?>
            <?php //endwhile; ?> 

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

