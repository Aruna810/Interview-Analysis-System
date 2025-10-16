<?php
session_start();
include 'config.php';

// Ensure user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// Get score from session
$score = isset($_SESSION['last_score']) ? $_SESSION['last_score'] : 0;
$max_score = isset($_SESSION['max_score']) ? $_SESSION['max_score'] : 0;

// Clear interview-related session data
unset($_SESSION['interview_role']);
unset($_SESSION['last_score']);
unset($_SESSION['max_score']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Thank You - TechNova Interview</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {background:#f8f9fa; font-family:Arial, sans-serif;}
.container {max-width:700px; margin:80px auto; text-align:center;}
.card {padding:40px; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.1);}
.btn-home {margin-top:30px;}
</style>
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Thank You for Completing the Interview!</h2>
        <p class="mt-4">Your Score: <strong><?php echo $score; ?> / <?php echo $max_score; ?></strong></p>
        <p>We appreciate your time and effort. Our team will get back to you soon with the results.</p>
        <a href="index.php" class="btn btn-primary btn-home">Go to Home</a>
    </div>
</div>
</body>
</html>




