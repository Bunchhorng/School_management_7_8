<?php include __DIR__ . '/../includes/header.php';?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | School Management System</title>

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

        .register-wrapper {
            max-width: 1100px;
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

        .register-title {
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

        .form-control,
        .form-select {
            background: #f8fafc;
            font-size: 14px;
        }

        .input-group .form-control {
            border-left: 0;
        }

        .form-control:focus {
            background: #fff;
            border-color: #86b7fe;
            box-shadow: none;
        }

        .input-group:focus-within .input-group-text {
            background: #fff;
            border-color: #86b7fe;
        }

        .btn-register {
            background: var(--primary);
            border-color: var(--primary);
            transition: .2s;
        }

        .btn-register:hover {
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
            .register-wrapper {
                max-width: 600px;
            }
        }
    </style>
</head>

<body>

<main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">

    <div class="register-wrapper w-100">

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
                            <i class="bi bi-person-plus-fill"></i>
                        </div>

                        <h1 class="fw-bold mb-3">
                            Join Our School Management Platform.
                        </h1>

                        <p class="text-white-50 lh-lg mb-4">
                            Create your account and get started
                            with an organized platform for managing
                            school activities and academic information.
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

                    <small class="text-white-50">
                        &copy; 2026 School Management System
                    </small>

                </div>

                <!-- RIGHT: REGISTER FORM -->
                <div class="col-lg-7 bg-white p-4 p-md-5 d-flex flex-column justify-content-center">

                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <div class="d-flex d-lg-none align-items-center gap-2">
                            <i class="bi bi-mortarboard-fill text-primary fs-3"></i>
                            <span class="fw-bold">School Management</span>
                        </div>

                        <a href="../index.php" class="back-link ms-auto">
                            <i class="bi bi-arrow-left me-1"></i>
                            Back to Home
                        </a>

                    </div>

                    <!-- Title -->
                    <div class="mb-4">

                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">
                            <i class="bi bi-person-plus me-1"></i>
                            Create Account
                        </span>

                        <h2 class="register-title mb-2">
                            Get Started Today
                        </h2>

                        <p class="text-secondary small">
                            Fill in your information to create your
                            school management account.
                        </p>

                    </div>

                    <!-- REGISTER FORM: UI ONLY -->
                    <form>

                        <div class="row g-3">

                            <!-- Full Name -->
                            <div class="col-md-6">
                                <label for="fullName" class="form-label">
                                    Full Name
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text px-3">
                                        <i class="bi bi-person"></i>
                                    </span>

                                    <input type="text"
                                           id="fullName"
                                           name="full_name"
                                           class="form-control py-3"
                                           placeholder="Your full name"
                                           autocomplete="name">
                                </div>
                            </div>

                            <!-- Username -->
                            <div class="col-md-6">
                                <label for="username" class="form-label">
                                    Username
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text px-3">
                                        <i class="bi bi-at"></i>
                                    </span>

                                    <input type="text"
                                           id="username"
                                           name="username"
                                           class="form-control py-3"
                                           placeholder="Choose username"
                                           autocomplete="username">
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email" class="form-label">
                                    Email Address
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text px-3">
                                        <i class="bi bi-envelope"></i>
                                    </span>

                                    <input type="email"
                                           id="email"
                                           name="email"
                                           class="form-control py-3"
                                           placeholder="example@email.com"
                                           autocomplete="email">
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <label for="phone" class="form-label">
                                    Phone Number
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text px-3">
                                        <i class="bi bi-telephone"></i>
                                    </span>

                                    <input type="tel"
                                           id="phone"
                                           name="phone"
                                           class="form-control py-3"
                                           placeholder="Enter phone number"
                                           autocomplete="tel">
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="col-md-6">
                                <label for="password" class="form-label">
                                    Password
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text px-3">
                                        <i class="bi bi-lock"></i>
                                    </span>

                                    <input type="password"
                                           id="password"
                                           name="password"
                                           class="form-control py-3"
                                           placeholder="Create password"
                                           autocomplete="new-password">
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-md-6">
                                <label for="confirmPassword" class="form-label">
                                    Confirm Password
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text px-3">
                                        <i class="bi bi-shield-lock"></i>
                                    </span>

                                    <input type="password"
                                           id="confirmPassword"
                                           name="confirm_password"
                                           class="form-control py-3"
                                           placeholder="Confirm password"
                                           autocomplete="new-password">
                                </div>
                            </div>

                            <!-- Terms -->
                            <div class="col-12 mt-4">
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           id="terms">

                                    <label class="form-check-label small text-secondary"
                                           for="terms">
                                        I agree to the
                                        <a href="#" class="text-primary text-decoration-none">
                                            Terms & Conditions
                                        </a>
                                        and
                                        <a href="#" class="text-primary text-decoration-none">
                                            Privacy Policy
                                        </a>.
                                    </label>
                                </div>
                            </div>

                            <!-- Create Account Button -->
                            <div class="col-12 mt-4">
                                <button type="button"
                                        class="btn btn-primary btn-register w-100 py-3 rounded-3 fw-semibold">

                                    <i class="bi bi-person-plus me-2"></i>
                                    Create Account
                                    <i class="bi bi-arrow-right ms-2"></i>

                                </button>
                            </div>

                        </div>

                    </form>

                    <!-- Login Link -->
                    <div class="text-center mt-4">
                        <p class="text-secondary small mb-0">
                            Already have an account?
                            <a href="login.php"
                               class="text-primary fw-semibold text-decoration-none">
                                Sign In
                            </a>
                        </p>
                    </div>

                    <!-- Footer -->
                    <div class="text-center mt-4 pt-3 border-top">
                        <small class="text-secondary">
                            <i class="bi bi-shield-check text-success me-1"></i>
                            School Management System
                        </small>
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
