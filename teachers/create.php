<?php

require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$conn = connect_db();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $gender   = $_POST['gender'] ?? '';
    $age      = $_POST['age'] ?? '';
    $position = trim($_POST['position'] ?? '');

    $profile = '';

    if (
        !empty($name) &&
        !empty($gender) &&
        !empty($age) &&
        !empty($position)
    ) {

        // Check uploaded image
        if (isset($_FILES['profile']) && $_FILES['profile']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['profile']['error'] !== UPLOAD_ERR_OK) {
                $error = "Image upload failed.";
            } else {

                $file = $_FILES['profile'];

                // Maximum 2MB
                if ($file['size'] > 2 * 1024 * 1024) {

                    $error = "Image size must not exceed 2MB.";
                } else {

                    // Validate actual image MIME type
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mime = $finfo->file($file['tmp_name']);

                    $allowed = [
                        'image/jpeg' => 'jpg',
                        'image/png'  => 'png',
                        'image/webp' => 'webp'
                    ];

                    if (!isset($allowed[$mime]) || getimagesize($file['tmp_name']) === false) {

                        $error = "Only JPG, PNG and WEBP images are allowed.";
                    } else {

                        // Create upload directory
                        $uploadDir = __DIR__ . '/../uploads/teachers/';

                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0755, true);
                        }

                        // Generate unique filename
                        $filename = uniqid('teacher_', true) . '.' . $allowed[$mime];

                        $destination = $uploadDir . $filename;

                        if (move_uploaded_file($file['tmp_name'], $destination)) {

                            $profile = $filename;
                        } else {

                            $error = "Failed to save profile image.";
                        }
                    }
                }
            }
        }

        // Insert database if no error
        if (empty($error)) {

            $sql = "INSERT INTO teachers
                (name, gender, age, position, profile)
                VALUES (?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssiss",
                $name,
                $gender,
                $age,
                $position,
                $profile
            );

            if (mysqli_stmt_execute($stmt)) {

                header("Location: index.php");
                exit;
            } else {

                $error = "Failed to create teacher.";
            }

            mysqli_stmt_close($stmt);
        }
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

            <!-- Page Header -->
            <div class="mb-4">

                <h3 class="fw-bold mb-1">Create Teacher</h3>

                <p class="text-body-secondary mb-0">
                    Add a new teacher to the school management system.
                </p>

            </div>

            <!-- Create Form Card -->
            <div class="card border-0 shadow-sm rounded-4">

                <!-- Card Header -->
                <div class="card-header bg-body border-0 p-4">

                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-person-plus text-primary me-2"></i>
                        Teacher Information
                    </h5>

                    <small class="text-body-secondary">
                        Enter the teacher's personal information below.
                    </small>

                </div>

                <div class="card-body p-4">

                    <!-- Error Message -->
                    <?php if (!empty($error)): ?>

                        <div class="alert alert-danger rounded-3">
                            <i class="bi bi-exclamation-circle me-2"></i>
                            <?= htmlspecialchars($error); ?>
                        </div>

                    <?php endif; ?>

                    <!-- Form -->
                    <form action="" method="POST" enctype="multipart/form-data">

                        <div class="row g-4">

                            <!-- Full Name -->
                            <div class="col-md-6">

                                <label for="name" class="form-label fw-semibold">
                                    Full Name <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="form-control"
                                    placeholder="Enter teacher name"
                                    required>

                            </div>

                            <!-- Gender -->
                            <div class="col-md-6">

                                <label for="gender" class="form-label fw-semibold">
                                    Gender <span class="text-danger">*</span>
                                </label>

                                <select name="gender" id="gender" class="form-select" required>

                                    <option value="">Select Gender</option>

                                    <option value="male">
                                        Male
                                    </option>

                                    <option value="female">
                                        Female
                                    </option>

                                </select>

                            </div>

                            <!-- Age -->
                            <div class="col-md-6">

                                <label for="age" class="form-label fw-semibold">
                                    Age <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="age"
                                    id="age"
                                    class="form-control"
                                    placeholder="Enter age"
                                    min="18"
                                    max="100"
                            
                                    required>

                            </div>

                            <!-- Position -->
                            <div class="col-md-6">

                                <label for="position" class="form-label fw-semibold">
                                    Position <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="position"
                                    id="position"
                                    class="form-control"
                                    placeholder="e.g. Mathematics Teacher"
                                    required>

                            </div>

                            <!-- Profile Image -->
                            <div class="col-12">

                                <label for="profile" class="form-label fw-semibold">
                                    Teacher Profile Image
                                </label>

                                <input
                                    type="file"
                                    name="profile"
                                    id="profile"
                                    class="form-control"
                                    accept="image/png, image/jpeg, image/webp">

                                <small class="text-body-secondary">
                                    Supported formats: JPG, PNG, WEBP. Maximum size: 2MB.
                                </small>

                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">

                            <a href="index.php"
                                class="btn btn-light border rounded-3 px-4">

                                <i class="bi bi-arrow-left me-2"></i>
                                Cancel

                            </a>

                            <button type="submit"
                                class="btn btn-primary rounded-3 px-4">

                                <i class="bi bi-plus-circle me-2"></i>
                                Create Teacher

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </main>

    </div>

</div>
```