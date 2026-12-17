
<?php
// Authentication (enable when ready)
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$error = "";
$conn = connect_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $age = filter_var($_POST['age'] ?? '', FILTER_VALIDATE_INT);
    $gender = $_POST['gender'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name === '' || $age === false || $age <= 0 ||
        !in_array($gender, ['Male', 'Female'], true)) {

        $error = "Please enter valid student information.";

    } else {

        $sql = "INSERT INTO students
                (name, age, gender, phone, address, created_at, updated_ad)
                VALUES (?, ?, ?, ?, ?, NOW(), NOW())";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sisss",
            $name,
            $age,
            $gender,
            $phone,
            $address
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);

            header("Location: index.php");
            exit();
        } else {
            $error = "Failed to create student.";
        }

        mysqli_stmt_close($stmt);
    }

    $conn->close();
}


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

    <div class="card border-0 shadow-sm rounded-3">

        <!-- Card Header -->
        <div class="card-header bg-white border-bottom p-4">
            <h4 class="mb-1 fw-bold">Add New Record</h4>
            <p class="text-muted mb-0">
                Please fill in the information below.
            </p>
        </div>

        <!-- Card Body -->
        <div class="card-body p-4">

            <form action="" method="POST">

                <div class="row g-3">

                    <!-- Name -->
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">
                            Full Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control"
                               id="name"
                               name="name"
                               placeholder="Enter full name"
                               required>
                    </div>

                    <!-- Age -->
                    <div class="col-md-6">
                        <label for="age" class="form-label fw-semibold">
                            Age <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               class="form-control"
                               id="age"
                               name="age"
                               placeholder="Enter age"
                               min="1"
                               max="120"
                               required>
                    </div>

                    <!-- Gender -->
                    <div class="col-md-6">
                        <label for="gender" class="form-label fw-semibold">
                            Gender <span class="text-danger">*</span>
                        </label>
                        <select class="form-select"
                                id="gender"
                                name="gender"
                                required>
                            <option value="" selected disabled>
                                Select gender
                            </option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">
                            Phone Number <span class="text-danger">*</span>
                        </label>
                        <input type="tel"
                               class="form-control"
                               id="phone"
                               name="phone"
                               placeholder="Enter phone number"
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
                                  rows="4"
                                  placeholder="Enter your address"></textarea>
                    </div>

                </div>

                <hr class="my-4">

                <!-- Form Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <button type="reset"
                            class="btn btn-outline-secondary px-4">
                        Reset
                    </button>

                    <button type="submit"
                            class="btn btn-primary px-4">
                        Save Record
                    </button>
                </div>

            </form>

        </div>
    </div>

</main>

    </div>

</div>


<?php


?>