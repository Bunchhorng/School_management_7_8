<?php 
session_start();

require_once __DIR__ . '/../config/database.php';

$conn = connect_db();
$error = "";

// Redirect if already logged in
if (!empty($_SESSION['user_id'])) {
    header("Location: ../dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    if (empty($email) || $password === "") {
        $error = "All fields are required";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address";
    } else {

        $stmt = $conn->prepare(
            "SELECT id, username, email, password, role, status
             FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {

            if ($user['status'] !== 'active') {
                $error = "Your account is not active";

            } else {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                $stmt->close();
                $conn->close();

                header("Location: ../dashboard.php");
                exit;
            }

        } else {
            $error = "Invalid email or password";
        }

        $stmt->close();
    }
}

$conn->close();

include __DIR__ . '/../includes/header.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | School Management System</title>
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --navy: #111827;
            --muted: #64748b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
        }

        .login-wrapper {
            max-width: 1050px;
        }

        .brand-panel {
            background: linear-gradient(145deg, #2563eb, #1e40af);
            position: relative;
            overflow: hidden;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 340px;
            height: 340px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
            right: -140px;
            bottom: -140px;
            pointer-events: none;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: rgba(255,255,255,.18);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .school-illustration {
            width: 100px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 25px;
            font-size: 50px;
        }

        .login-title {
            color: var(--navy);
            font-weight: 800;
            letter-spacing: -1px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .input-group-text {
            background: #f8fafc;
            color: #94a3b8;
            border-right: 0;
        }

        .form-control {
            border-left: 0;
            background: #f8fafc;
            font-size: 14px;
        }

        .form-control:focus {
            background: #fff;
            border-color: #86b7fe;
            box-shadow: none;
        }

        .input-group:focus-within .input-group-text {
            border-color: #86b7fe;
            background: #fff;
        }

        .btn-login {
            background: var(--primary);
            border-color: var(--primary);
            transition: .2s;
        }

        .btn-login:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .back-link {
            color: var(--muted);
            font-size: 13px;
            text-decoration: none;
        }

        .back-link:hover {
            color: var(--primary);
        }

        .feature-item {
            font-size: 14px;
            color: rgba(255,255,255,.85);
        }

        @media (max-width: 991.98px) {
            .login-wrapper {
                max-width: 540px;
            }
        }
    </style>
</head>

<body>

<main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">

    <div class="login-wrapper w-100">

        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="row g-0">

                <!-- LEFT: SCHOOL BRANDING -->
                <div class="col-lg-5 brand-panel text-white d-none d-lg-flex flex-column justify-content-between p-5">

                    <!-- Logo -->
                    <div class="d-flex align-items-center gap-3">

                        <div class="brand-icon">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>

                        <div>
                            <h5 class="fw-bold mb-0">
                                School Management
                            </h5>
                            <small class="text-white-50">
                                Education Management System
                            </small>
                        </div>

                    </div>

                    <!-- Branding Content -->
                    <div class="py-5">

                        <div class="school-illustration mb-4">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>

                        <h1 class="fw-bold mb-3">
                            Welcome Back to Your School Portal.
                        </h1>

                        <p class="text-white-50 lh-lg mb-4">
                            Manage students, teachers, classes,
                            and academic activities through one
                            secure and organized platform.
                        </p>

                        <div class="d-flex align-items-center gap-3 mb-3 feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Student Management</span>
                        </div>

                        <div class="d-flex align-items-center gap-3 mb-3 feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Teacher Management</span>
                        </div>

                        <div class="d-flex align-items-center gap-3 feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Academic Management</span>
                        </div>

                    </div>

                    <!-- Footer -->
                    <small class="text-white-50">
                        &copy; 2026 School Management System
                    </small>

                </div>

                <!-- RIGHT: LOGIN FORM -->
                <div class="col-lg-7 bg-white p-4 p-md-5 d-flex flex-column justify-content-center">

                    <!-- Back Home -->
                    <div class="d-flex justify-content-between align-items-center mb-5">

                        <div class="d-flex d-lg-none align-items-center gap-2">
                            <i class="bi bi-mortarboard-fill text-primary fs-3"></i>
                            <span class="fw-bold">School Management</span>
                        </div>

                        <a href="index.php" class="back-link ms-auto">
                            <i class="bi bi-arrow-left me-1"></i>
                            Back to Home
                        </a>

                    </div>

                    <!-- Form Heading -->
                    <div class="mb-4">

                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">
                            <i class="bi bi-shield-lock me-1"></i>
                            School Portal Access
                        </span>

                        <h2 class="login-title mb-2">
                            Sign In
                        </h2>

                        <p class="text-secondary small">
                            Welcome back! Enter your credentials
                            to continue.
                        </p>

                    </div>

                    <!-- Login Form -->
                    <form method="post">

                        <!-- Email -->
                        <div class="mb-4">

                            <label for="email" class="form-label">
                                Email Address
                            </label>

                            <div class="input-group">
                                <span class="input-group-text px-3">
                                    <i class="bi bi-envelope fs-5"></i>
                                </span>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control py-3"
                                    placeholder="Enter your email address"
                                    autocomplete="email"
                                >
                            </div>

                        </div>

                        <!-- Password -->
                        <div class="mb-3">

                            <div class="d-flex justify-content-between align-items-center mb-2">

                                <label for="password" class="form-label mb-0">
                                    Password
                                </label>

                                <a href="#"
                                   class="text-primary text-decoration-none small fw-semibold">
                                    Forgot Password?
                                </a>

                            </div>

                            <div class="input-group">

                                <span class="input-group-text px-3">
                                    <i class="bi bi-lock fs-5"></i>
                                </span>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control py-3"
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
                                >

                            </div>

                        </div>

                        <!-- Remember Me -->
                        <div class="form-check mb-4">

                            <input class="form-check-input"
                                   type="checkbox"
                                   id="rememberMe">

                            <label class="form-check-label small text-secondary"
                                   for="rememberMe">
                                Remember me
                            </label>
                        </div>

                        <!-- Login Button -->
                        <button type="submit"
                                class="btn btn-primary btn-login w-100 py-3 rounded-3 fw-semibold">

                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Sign In
                            <i class="bi bi-arrow-right ms-2"></i>

                        </button>
                        <!-- Create Account Link -->
                        <div class="text-center mt-4">
                            <p class="text-secondary small mb-0">
                                Don't have an account?
                                <a href="/php_7_8_workspace/school_management/auth/register.php"
                                class="text-primary fw-semibold text-decoration-none">
                                    <i class="bi bi-person-plus me-1"></i>
                                    Create an Account
                                </a>
                            </p>
                        </div>

                    </form>

                    <!-- Footer -->
                    <div class="text-center mt-4">

                        <p class="small text-secondary mb-3">
                            Authorized school personnel only.
                        </p>

                        <div class="d-flex align-items-center justify-content-center gap-2 text-secondary small">
                            <i class="bi bi-shield-check text-success"></i>
                            Secure School Management Portal
                        </div>

                    </div>

                </div>

            </div>
        </div>

        <!-- Bottom Copyright -->
        <p class="text-center text-secondary small mt-4 mb-0">
            &copy; 2026 School Management System.
            All rights reserved.
        </p>

    </div>

</main>

</body>
</html>
