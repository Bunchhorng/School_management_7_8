
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | School Management System</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --navy: #111827;
            --text: #172033;
            --muted: #64748b;
            --background: #f8fafc;
            --border: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */

        .navbar {
            height: 82px;
            background: #fff;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 max(6%, calc((100% - 1250px) / 2));
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--navy);
        }

        .logo-icon {
            height: 45px;
            width: 45px;
            background: var(--primary);
            color: white;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 24px;
        }

        .logo-text strong {
            display: block;
            font-size: 16px;
            letter-spacing: -0.4px;
        }

        .logo-text span {
            display: block;
            font-size: 11px;
            color: var(--muted);
            margin-top: 4px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 35px;
        }

        .nav-links a {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            transition: .2s;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border-radius: 10px;
            padding: 14px 23px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff !important;
            border: 1px solid var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-outline {
            background: white;
            border: 1px solid #cbd5e1;
            color: var(--text);
        }

        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        /* HERO SECTION */

        .hero {
            max-width: 1250px;
            min-height: 620px;
            margin: auto;
            padding: 80px 25px;
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            align-items: center;
            gap: 60px;
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .hero-content h1 {
            font-size: clamp(36px, 4.2vw, 58px);
            line-height: 1.16;
            letter-spacing: -2px;
            font-weight: 800;
            color: var(--navy);
        }

        .hero-content h1 span {
            color: var(--primary);
        }

        .hero-content p {
            margin-top: 25px;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.9;
            max-width: 510px;
        }

        .hero-buttons {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-top: 32px;
            flex-wrap: wrap;
        }

        .hero-note {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 35px;
            color: #64748b;
            font-size: 12px;
        }

        .hero-note i {
            color: #16a34a;
            font-size: 17px;
        }

        /* HERO ILLUSTRATION */

        .hero-visual {
            position: relative;
            background: linear-gradient(140deg, #dbeafe, #eff6ff 60%, #e0e7ff);
            border-radius: 30px;
            min-height: 420px;
            padding: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .hero-visual::before,
        .hero-visual::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(37,99,235,.12);
        }

        .hero-visual::before {
            width: 430px;
            height: 430px;
        }

        .hero-visual::after {
            width: 320px;
            height: 320px;
        }

        .illustration-card {
            position: relative;
            z-index: 2;
            width: 290px;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 25px 70px rgba(30,64,175,.14);
            text-align: center;
        }

        .illustration-logo {
            width: 85px;
            height: 85px;
            border-radius: 22px;
            background: #eff6ff;
            color: var(--primary);
            display: grid;
            place-items: center;
            font-size: 45px;
            margin: 0 auto 24px;
        }

        .illustration-card h3 {
            font-size: 19px;
            margin-bottom: 10px;
        }

        .illustration-card > p {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.7;
        }

        .illustration-items {
            margin-top: 22px;
            display: grid;
            gap: 10px;
            text-align: left;
        }

        .illustration-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: #f8fafc;
            border-radius: 9px;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
        }

        .illustration-item i {
            font-size: 18px;
            color: var(--primary);
        }

        .floating-icon {
            position: absolute;
            z-index: 3;
            width: 65px;
            height: 65px;
            background: white;
            border-radius: 17px;
            display: grid;
            place-items: center;
            font-size: 30px;
            box-shadow: 0 12px 35px rgba(30,64,175,.12);
        }

        .floating-icon.one {
            top: 45px;
            right: 30px;
            color: #f59e0b;
            transform: rotate(12deg);
        }

        .floating-icon.two {
            bottom: 45px;
            left: 18px;
            color: #10b981;
            transform: rotate(-12deg);
        }

        /* FEATURES */

        .features-section {
            padding: 85px 6%;
            background: white;
        }

        .section-heading {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 45px;
        }

        .section-heading span {
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .section-heading h2 {
            font-size: 32px;
            margin: 13px 0;
            letter-spacing: -1px;
        }

        .section-heading p {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.8;
        }

        .features-grid {
            max-width: 1150px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            padding: 30px;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: white;
            transition: .25s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(15,23,42,.06);
            border-color: #bfdbfe;
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            background: #eff6ff;
            color: var(--primary);
            display: grid;
            place-items: center;
            font-size: 25px;
            margin-bottom: 23px;
        }

        .feature-card h3 {
            font-size: 16px;
            margin-bottom: 12px;
        }

        .feature-card p {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.8;
        }

        /* CTA */

        .cta-section {
            padding: 75px 20px;
            text-align: center;
            background: var(--navy);
            color: white;
        }

        .cta-section h2 {
            font-size: 30px;
            margin-bottom: 14px;
        }

        .cta-section p {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 28px;
        }

        /* FOOTER */

        footer {
            background: #0b1220;
            color: #94a3b8;
            text-align: center;
            padding: 24px;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .navbar {
                padding: 0 5%;
            }

            .nav-links {
                gap: 15px;
            }

            .nav-links .nav-item {
                display: none;
            }

            .hero {
                grid-template-columns: 1fr;
                text-align: center;
                padding: 60px 25px;
                gap: 50px;
            }

            .hero-content p {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-buttons,
            .hero-note {
                justify-content: center;
            }

            .hero-visual {
                max-width: 550px;
                width: 100%;
                margin: auto;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .logo-text strong {
                font-size: 13px;
            }

            .logo-text span {
                font-size: 10px;
            }

            .navbar {
                height: 72px;
            }

            .navbar .btn {
                padding: 11px 16px;
            }

            .hero-content h1 {
                letter-spacing: -1px;
            }

            .hero-visual {
                min-height: 370px;
                padding: 20px;
            }

            .illustration-card {
                width: min(100%, 270px);
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .section-heading h2 {
                font-size: 26px;
            }

            .cta-section h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION -->
    <header class="navbar">

        <a href="index.html" class="logo">
            <div class="logo-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <div class="logo-text">
                <strong>School Management</strong>
                <span>Education Management System</span>
            </div>
        </a>

        <nav class="nav-links" aria-label="Main navigation">
            <a href="#home" class="nav-item">Home</a>
            <a href="#features" class="nav-item">Features</a>
            <a href="#about" class="nav-item">About</a>
            <a href="/php_7_8_workspace/school_management/auth/login.php" class="btn btn-primary">
                <i class="bi bi-box-arrow-in-right"></i>
                Login
            </a>
        </nav>

    </header>

    <main>

        <!-- WELCOME HERO -->
        <section class="hero" id="home">

            <div class="hero-content">

                <div class="hero-tag">
                    <i class="bi bi-stars"></i>
                    Welcome to Our School Portal
                </div>

                <h1>
                    Welcome to the
                    <span>School Management</span>
                    System
                </h1>

                <p>
                    A smarter and simpler way to manage your school.
                    Connect administrators, teachers, and students
                    through one secure and organized platform.
                </p>

                <div class="hero-buttons">

                    <a href="login.php" class="btn btn-primary">
                        Get Started
                        <i class="bi bi-arrow-right"></i>
                    </a>

                    <a href="#features" class="btn btn-outline">
                        <i class="bi bi-grid"></i>
                        Explore Features
                    </a>

                </div>

                <div class="hero-note">
                    <i class="bi bi-shield-check"></i>
                    Secure, organized, and easy to use
                </div>

            </div>

            <!-- HERO VISUAL -->
            <div class="hero-visual">

                <div class="floating-icon one">
                    <i class="bi bi-award"></i>
                </div>

                <div class="floating-icon two">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

                <div class="illustration-card">

                    <div class="illustration-logo">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <h3>Your School, Connected</h3>

                    <p>
                        Everything your school needs
                        in one management platform.
                    </p>

                    <div class="illustration-items">

                        <div class="illustration-item">
                            <i class="bi bi-people"></i>
                            Student Management
                        </div>

                        <div class="illustration-item">
                            <i class="bi bi-person-badge"></i>
                            Teacher Management
                        </div>

                        <div class="illustration-item">
                            <i class="bi bi-journal-bookmark"></i>
                            Academic Management
                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- FEATURES -->
        <section class="features-section" id="features">

            <div class="section-heading">

                <span>OUR FEATURES</span>

                <h2>Everything You Need to Manage Your School</h2>

                <p>
                    Powerful and easy-to-use tools to simplify
                    school administration and improve daily operations.
                </p>

            </div>

            <div class="features-grid">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <h3>Student Management</h3>

                    <p>
                        Manage student profiles, enrollment,
                        academic records, and essential information.
                    </p>

                </div>

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-person-workspace"></i>
                    </div>

                    <h3>Teacher Management</h3>

                    <p>
                        Organize teacher profiles, assigned
                        subjects, classes, and teaching activities.
                    </p>

                </div>

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>

                    <h3>Attendance Tracking</h3>

                    <p>
                        Record attendance, monitor daily
                        participation, and manage attendance reports.
                    </p>

                </div>

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-book"></i>
                    </div>

                    <h3>Class Management</h3>

                    <p>
                        Organize classrooms, subjects,
                        academic schedules, and class assignments.
                    </p>

                </div>

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>

                    <h3>Reports & Analytics</h3>

                    <p>
                        Review academic progress, generate
                        reports, and monitor school performance.
                    </p>

                </div>

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>

                    <h3>Secure Access</h3>

                    <p>
                        Support role-based access for
                        administrators, teachers, and staff.
                    </p>

                </div>

            </div>

        </section>

        <!-- ABOUT / CTA -->
        <section class="cta-section" id="about">

            <h2>Ready to Get Started?</h2>

            <p>
                Sign in to access your school management portal.
            </p>

            <a href="/auth/login.php" class="btn btn-primary">
                <i class="bi bi-box-arrow-in-right"></i>
                Login to Your Account
            </a>

        </section>

    </main>

    <!-- FOOTER -->
    <footer>
        &copy; <span id="year"></span>
        School Management System. All Rights Reserved.
    </footer>

    <script>
        document.getElementById("year").textContent =
            new Date().getFullYear();
    </script>

</body>
</html>
