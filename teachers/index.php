```php
<?php
// Authentication
require_once __DIR__ . '/../auth/auth_check.php';

// Database
require_once __DIR__ . '/../config/database.php';

$conn = connect_db();

// Get all teachers
$sql = "SELECT * FROM teachers ORDER BY id DESC";
$teachers = mysqli_query($conn, $sql);

if (!$teachers) {
    die("Query Failed: " . mysqli_error($conn));
}

// Get teacher statistics
$stats_sql = "
    SELECT
        COUNT(*) AS total,
        COALESCE(SUM(LOWER(gender) = 'male'), 0) AS male,
        COALESCE(SUM(LOWER(gender) = 'female'), 0) AS female
    FROM teachers
";

$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);

// Total teachers
$total = (int) $stats['total'];
$male = (int) $stats['male'];
$female = (int) $stats['female'];

// Header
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
                                <p class="text-body-secondary mb-1">
                                    Total Teachers
                                </p>

                                <h3 class="fw-bold mb-1">
                                    <?= $total; ?>
                                </h3>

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
                                <p class="text-body-secondary mb-1">
                                    Male Teachers
                                </p>

                                <h3 class="fw-bold mb-1">
                                    <?= $male; ?>
                                </h3>

                                <small class="text-body-secondary">
                                    <?= $total > 0 ? round(($male / $total) * 100) : 0; ?>% of total teachers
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
                                <p class="text-body-secondary mb-1">
                                    Female Teachers
                                </p>

                                <h3 class="fw-bold mb-1">
                                    <?= $female; ?>
                                </h3>

                                <small class="text-body-secondary">
                                    <?= $total > 0 ? round(($female / $total) * 100) : 0; ?>% of total teachers
                                </small>
                            </div>

                            <div class="bg-danger-subtle text-danger rounded-3 p-3">
                                <i class="bi bi-person-hearts fs-4"></i>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Teacher Directory -->
            <div class="card border-0 shadow-sm rounded-4">

                <!-- Card Header -->
                <div class="card-header bg-body border-0 p-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <div>
                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-person-vcard text-primary me-2"></i>
                                Teacher Directory
                            </h5>

                            <small class="text-body-secondary">
                                View and manage all registered teachers.
                            </small>
                        </div>

                        <!-- Search -->
                        <div class="input-group" style="max-width: 300px;">

                            <span class="input-group-text bg-body border-end-0">
                                <i class="bi bi-search"></i>
                            </span>

                            <input
                                type="text"
                                class="form-control border-start-0"
                                id="searchTeacher"
                                placeholder="Search teacher..."
                            >

                        </div>

                    </div>

                </div>

                <!-- Teacher Cards -->
                <div class="card-body p-4">

                    <div class="row g-4" id="teacherContainer">

                        <?php if ($total > 0): ?>

                            <?php while ($teacher = mysqli_fetch_assoc($teachers)): ?>

                                <div class="col-xl-3 col-lg-4 col-md-6 teacher-item">

                                    <div class="card border rounded-4 h-100 shadow-sm teacher-card">

                                        <!-- Teacher Information -->
                                        <div class="card-body text-center p-4">

                                            <!-- Profile Image -->
                                            <?php if (!empty($teacher['profile'])): ?>

                                                <img
                                                    src="../uploads/teachers/<?= htmlspecialchars($teacher['profile']); ?>"
                                                    alt="Teacher Profile"
                                                    width="105"
                                                    height="105"
                                                    class="rounded-circle object-fit-cover border border-3 mb-3"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                >

                                                <div
                                                    class="rounded-circle bg-primary-subtle text-primary align-items-center justify-content-center mx-auto mb-3"
                                                    style="width:105px;height:105px;display:none;"
                                                >
                                                    <i class="bi bi-person-fill fs-1"></i>
                                                </div>

                                            <?php else: ?>

                                                <div
                                                    class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center mx-auto mb-3"
                                                    style="width:105px;height:105px;"
                                                >
                                                    <i class="bi bi-person-fill fs-1"></i>
                                                </div>

                                            <?php endif; ?>

                                            <!-- Teacher Name -->
                                            <h5 class="fw-bold mb-1">
                                                <?= htmlspecialchars($teacher['name']); ?>
                                            </h5>

                                            <!-- Position -->
                                            <p class="text-primary fw-semibold small mb-3">
                                                <?= htmlspecialchars($teacher['position']); ?>
                                            </p>

                                            <!-- Gender -->
                                            <div class="d-flex justify-content-center flex-wrap gap-2 mb-3">

                                                <?php
                                                $gender = strtolower($teacher['gender']);

                                                $genderClass = $gender === 'male'
                                                    ? 'bg-info-subtle text-info'
                                                    : 'bg-danger-subtle text-danger';
                                                ?>

                                                <span class="badge <?= $genderClass; ?> rounded-pill px-3 py-2">
                                                    <i class="bi bi-gender-ambiguous me-1"></i>
                                                    <?= htmlspecialchars(ucfirst($teacher['gender'])); ?>
                                                </span>

                                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    <?= htmlspecialchars($teacher['age']); ?> Years
                                                </span>

                                            </div>

                                            <hr>

                                            <!-- Teacher ID -->
                                            <div class="d-flex justify-content-between align-items-center mb-2">

                                                <small class="text-body-secondary">
                                                    Teacher ID
                                                </small>

                                                <small class="fw-semibold">
                                                    TCH-<?= str_pad($teacher['id'], 3, '0', STR_PAD_LEFT); ?>
                                                </small>

                                            </div>

                                            <!-- Created Date -->
                                            <div class="d-flex justify-content-between align-items-center">

                                                <small class="text-body-secondary">
                                                    Joined Date
                                                </small>

                                                <small class="fw-semibold">
                                                    <?= !empty($teacher['created_at'])
                                                        ? date('d M Y', strtotime($teacher['created_at']))
                                                        : 'N/A'; ?>
                                                </small>

                                            </div>

                                        </div>

                                        <!-- Card Footer -->
                                        <div class="card-footer bg-body border-0 p-3">

                                            <div class="d-flex gap-2">

                                                <!-- Edit Button -->
                                                <a
                                                    href="update.php?id=<?= (int) $teacher['id']; ?>"
                                                    class="btn btn-outline-warning rounded-3 flex-grow-1"
                                                >
                                                    <i class="bi bi-pencil-square me-1"></i>
                                                    Edit
                                                </a>

                                                <!-- Delete Button -->
                                                <form
                                                    action="delete.php"
                                                    method="POST"
                                                    class="flex-grow-1"
                                                    onsubmit="return confirm('Are you sure you want to delete this teacher?');"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="id"
                                                        value="<?= (int) $teacher['id']; ?>"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="btn btn-outline-danger rounded-3 w-100"
                                                    >
                                                        <i class="bi bi-trash me-1"></i>
                                                        Delete
                                                    </button>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <!-- Empty State -->
                            <div class="col-12 text-center py-5">

                                <div class="mb-3">
                                    <i class="bi bi-people text-body-secondary"
                                       style="font-size:65px;"></i>
                                </div>

                                <h5 class="fw-bold">
                                    No Teachers Found
                                </h5>

                                <p class="text-body-secondary">
                                    There are currently no registered teachers.
                                </p>

                                <a href="create.php" class="btn btn-primary rounded-3">
                                    <i class="bi bi-person-plus me-2"></i>
                                    Add First Teacher
                                </a>

                            </div>

                        <?php endif; ?>

                    </div>

                    <!-- No Search Results -->
                    <div id="noSearchResults" class="text-center py-5 d-none">

                        <i class="bi bi-search text-body-secondary"
                           style="font-size:50px;"></i>

                        <h6 class="fw-bold mt-3">
                            No Matching Teachers
                        </h6>

                        <p class="text-body-secondary mb-0">
                            Try searching with another keyword.
                        </p>

                    </div>

                </div>

                <!-- Footer -->
                <div class="card-footer bg-body border-0 p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <small class="text-body-secondary">
                            Total <?= $total; ?> teacher(s)
                        </small>

                        <small class="text-body-secondary">
                            <i class="bi bi-grid me-1"></i>
                            Card View
                        </small>

                    </div>

                </div>

            </div>

        </main>

    </div>

</div>

<!-- Search Function -->
<script>
    const searchInput = document.getElementById('searchTeacher');
    const teacherItems = document.querySelectorAll('.teacher-item');
    const noResults = document.getElementById('noSearchResults');

    searchInput.addEventListener('input', function () {

        const keyword = this.value.trim().toLowerCase();
        let visibleCount = 0;

        teacherItems.forEach(item => {

            const teacherInfo = item.textContent.toLowerCase();

            if (teacherInfo.includes(keyword)) {

                item.style.display = '';
                visibleCount++;

            } else {

                item.style.display = 'none';

            }

        });

        // Show empty search message
        if (visibleCount === 0 && teacherItems.length > 0) {

            noResults.classList.remove('d-none');

        } else {

            noResults.classList.add('d-none');

        }

    });
</script>

<!-- Custom Card Styling -->
<style>
    .teacher-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .teacher-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
    }

    .teacher-card img {
        object-fit: cover;
    }
</style>
```