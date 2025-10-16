<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechNova Solutions - Real-Time Interview System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            scroll-behavior: smooth;
        }

        /* Header */
        header {
            background-color: #1f3c88; /* dark blue */
            color: white;
            padding: 15px 0;
        }
        header h1 {
            margin: 0;
            font-weight: 700;
            font-size: 28px;
        }
        nav a {
            color: #ffd166; /* gold accent */
            margin: 0 15px;
            text-decoration: none;
            font-weight: 500;
        }
        nav a:hover {
            color: #ff7f50; /* coral accent */
        }

        /* Hero Section */
        .hero {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            background: linear-gradient(135deg,#1f3c88,#3f5fa3);
            color: white;
            padding: 120px 20px 80px 20px;
        }
        .hero h2 {
            font-size: 48px;
            font-weight: 700;
        }
        .hero p {
            max-width: 700px;
            font-size: 20px;
            margin: 20px 0 40px 0;
        }
        .btn-start {
            font-size: 18px;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            background-color: #ffd166;
            color: #1f3c88;
            border: none;
        }
        .btn-start:hover {
            background-color: #ff7f50;
            color: white;
        }

        /* Features Section */
        .features {
            padding: 80px 20px;
            text-align: center;
            background: #f0f4f8;
        }
        .features h3 {
            font-size: 32px;
            margin-bottom: 50px;
            color: #1f3c88;
        }
        .feature-item {
            padding: 20px;
        }
        .feature-item i {
            font-size: 48px;
            color: #1f3c88;
            margin-bottom: 15px;
        }
        .feature-item h5 {
            font-weight: 600;
            margin-bottom: 10px;
        }

        /* Roles Section */
        .roles {
            padding: 80px 20px;
            text-align: center;
        }
        .roles h3 {
            font-size: 32px;
            margin-bottom: 50px;
            color: #1f3c88;
        }
        .role-card {
            padding: 30px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        .role-card h5 {
            font-weight: 600;
            margin-bottom: 15px;
        }

        /* Achievements Section */
        .achievements {
            padding: 80px 20px;
            text-align: center;
            background: #f0f4f8;
        }
        .achievement-item {
            font-size: 18px;
            margin: 20px 0;
        }

        /* Footer */
        footer {
            background: #1f3c88;
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        footer a {
            color: #ffd166;
            text-decoration: none;
        }
        footer a:hover {
            color: #ff7f50;
        }

        @media screen and (max-width: 768px){
            .hero h2 { font-size: 32px; }
            .hero p { font-size: 16px; }
        }
    </style>
</head>
<body>

<!-- Header -->
<header class="d-flex justify-content-between align-items-center px-4">
    <h1>TechNova Solutions</h1>
    <nav>
        <a href="#hero">Home</a>
        <a href="#features">Why Choose Us</a>
        <a href="#roles">Roles</a>
        <a href="#achievements">Achievements</a>
        <a href="login.php">Candidate Login</a>
        <a href="register.php">Register</a>
        <a href="status.php">Check Status</a> <!-- ✅ Added Status Page -->
        <a href="admin_login.php">Admin Login</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero" id="hero">
    <h2>Real-Time AI-Powered Interview Analysis</h2>
    <p>TechNova Solutions brings innovation to recruitment. Our AI-driven interview platform evaluates candidates in real-time with voice and text analysis, ensuring the best hires for HR, managerial, and technical roles.</p>
    <a href="login.php" class="btn btn-start">Get Started</a>
</section>

<!-- Features Section -->
<section class="features" id="features">
    <h3>Why Choose TechNova Interview System?</h3>
    <div class="row justify-content-center">
        <div class="col-md-4 feature-item">
            <i class="bi bi-speedometer2"></i>
            <h5>Real-Time Analysis</h5>
            <p>Instant feedback on answers with scoring, sentiment, grammar, and keyword detection.</p>
        </div>
        <div class="col-md-4 feature-item">
            <i class="bi bi-people"></i>
            <h5>Role-Specific Questions</h5>
            <p>Custom interview questions for HR, Managers, Developers, Testers, Designers, and Analysts.</p>
        </div>
        <div class="col-md-4 feature-item">
            <i class="bi bi-patch-check"></i>
            <h5>Reliable & Accurate</h5>
            <p>Evaluations backed by intelligent keyword detection and grammar analysis to ensure consistency.</p>
        </div>
    </div>
</section>

<!-- Roles Section -->
<section class="roles" id="roles">
    <h3>Roles Available for Interview</h3>
    <div class="row justify-content-center g-4">
        <div class="col-md-3 role-card">
            <h5>HR</h5>
            <p>Human Resource roles focusing on team management, hiring, and candidate evaluation.</p>
        </div>
        <div class="col-md-3 role-card">
            <h5>Manager</h5>
            <p>Leadership roles requiring decision making, problem-solving, and project oversight.</p>
        </div>
        <div class="col-md-3 role-card">
            <h5>Software Developer</h5>
            <p>Technical coding roles requiring problem-solving, algorithmic skills, and teamwork.</p>
        </div>
        <div class="col-md-3 role-card">
            <h5>Tester</h5>
            <p>Quality assurance roles responsible for testing software and finding critical bugs.</p>
        </div>
        <div class="col-md-3 role-card">
            <h5>UI/UX Designer</h5>
            <p>Design roles focusing on user interface, experience, and product aesthetics.</p>
        </div>
        <div class="col-md-3 role-card">
            <h5>Business Analyst</h5>
            <p>Analyzing business requirements and bridging the gap between technical teams and stakeholders.</p>
        </div>
    </div>
</section>

<!-- Achievements Section -->
<section class="achievements" id="achievements">
    <h3>Our Achievements</h3>
    <p class="achievement-item">🏆 Ranked among Top 50 Innovative IT Companies in 2025</p>
    <p class="achievement-item">🌐 Delivered 200+ global projects successfully</p>
    <p class="achievement-item">🤖 Developed AI-powered platforms for Fortune 500 clients</p>
    <p class="achievement-item">💡 Winner of Best Emerging Tech Company 2024</p>
</section>

<!-- Footer -->
<footer>
    &copy; <?php echo date('Y'); ?> TechNova Solutions. All Rights Reserved. | 
    <a href="login.php">Candidate Login</a> | 
    <a href="register.php">Register</a> | 
    <a href="status.php">Check Status</a> | <!-- ✅ Added Status Link in Footer -->
    <a href="admin_login.php">Admin Login</a>
</footer>

</body>
</html>







