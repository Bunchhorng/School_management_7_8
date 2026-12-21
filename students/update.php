<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$conn = connect_db();
$error = "";

// Get student ID
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id <= 0) {
    header("Location: index.php");
    exit();
}

// Get old student information
$sql = "SELECT * FROM students WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Check if student exists
if (!$student) {
    header("Location: index.php");
    exit();
}

// Update student
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $age = filter_var($_POST['age'] ?? '', FILTER_VALIDATE_INT);
    $gender = $_POST['gender'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (
        empty($name) ||
        $age === false ||
        $age < 1 ||
        $age > 120 ||
        !in_array($gender, ['male', 'female', 'other'], true) ||
        empty($phone)
    ) {
        $error = "Please enter valid student information.";

    } else {

        $sql = "UPDATE students SET
                    name = ?,
                    age = ?,
                    gender = ?,
                    phone = ?,
                    address = ?,
                    updated_at = NOW()
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sisssi",
            $name,
            $age,
            $gender,
            $phone,
            $address,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {

            mysqli_stmt_close($stmt);

            header("Location: index.php");
            exit();

        } else {
            $error = "Failed to update student.";
        }

        mysqli_stmt_close($stmt);
    }
}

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

            <div class="card border-0 shadow-sm rounded-3">

                <!-- Card Header -->
                <div class="card-header bg-white border-bottom p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <h4 class="mb-1 fw-bold">
                                Update Student
                            </h4>

                            <p class="text-muted mb-0">
                                Update student information below.
                            </p>
                        </div>

                        <a href="index.php"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Back
                        </a>

                    </div>

                </div>

                <!-- Card Body -->
                <div class="card-body p-4">

                    <!-- Error Message -->
                    <?php if (!empty($error)): ?>

                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error); ?>
                        </div>

                    <?php endif; ?>

                    <form action="" method="POST">

                        <div class="row g-3">

                            <!-- Name -->
                            <div class="col-md-6">

                                <label for="name" class="form-label fw-semibold">
                                    Full Name
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       class="form-control"
                                       id="name"
                                       name="name"
                                       value="<?= htmlspecialchars($student['name']); ?>"
                                       required>

                            </div>

                            <!-- Age -->
                            <div class="col-md-6">

                                <label for="age" class="form-label fw-semibold">
                                    Age
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="number"
                                       class="form-control"
                                       id="age"
                                       name="age"
                                       value="<?= $student['age']; ?>"
                                       min="1"
                                       max="120"
                                       required>

                            </div>

                            <!-- Gender -->
                            <div class="col-md-6">

                                <label for="gender" class="form-label fw-semibold">
                                    Gender
                                    <span class="text-danger">*</span>
                                </label>

                                <select class="form-select"
                                        id="gender"
                                        name="gender"
                                        required>

                                    <option value="male"
                                        <?= $student['gender'] === 'male' ? 'selected' : ''; ?>>
                                        Male
                                    </option>

                                    <option value="female"
                                        <?= $student['gender'] === 'female' ? 'selected' : ''; ?>>
                                        Female
                                    </option>

                                    <option value="other"
                                        <?= $student['gender'] === 'other' ? 'selected' : ''; ?>>
                                        Other
                                    </option>

                                </select>

                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">

                                <label for="phone" class="form-label fw-semibold">
                                    Phone Number
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="tel"
                                       class="form-control"
                                       id="phone"
                                       name="phone"
                                       value="<?= htmlspecialchars($student['phone'] ?? ''); ?>"
                                       required>

                            </div>

                            <!-- Address -->
                            <div class="col-12">

                                <label for="address" class="form-label fw-semibold">
                                    Address
                                </label>

                                <textarea class="form-control"
                                          id="address"
                                          name="address"
                                          rows="4"><?= htmlspecialchars($student['address'] ?? ''); ?></textarea>

                            </div>

                        </div>

                        <hr class="my-4">

                        <!-- Form Buttons -->
                        <div class="d-flex justify-content-end gap-2">

                            <a href="index.php"
                               class="btn btn-outline-secondary px-4">
                                Cancel
                            </a>

                            <button type="submit"
                                    class="btn btn-primary px-4">
                                Update Record
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </main>

    </div>

</div>