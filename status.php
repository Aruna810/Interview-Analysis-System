<?php
session_start();
include 'config.php';

// Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ==========================
// Fetch user info securely
// ==========================
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();
$stmt->close();

// ==========================
// Fetch user result securely
// ==========================
$stmt2 = $conn->prepare("SELECT result FROM results WHERE user_id = ?");
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$result_result = $stmt2->get_result();

if ($result_result->num_rows > 0) {
    $status = $result_result->fetch_assoc()['result'];
} else {
    $status = "Pending";
}
$stmt2->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Interview Status - TechNova Solutions</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #f4f6f8;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.container {
    max-width: 600px;
    margin: 80px auto;
    background: #ffffff;
    border-radius: 15px;
    padding: 40px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    text-align: center;
}
h2 { color: #1f3c88; margin-bottom: 10px; }
p { color: #555; }
.status {
    font-size: 24px;
    font-weight: bold;
    margin-top: 15px;
}
.selected { color: #28a745; }
.rejected { color: #dc3545; }
.pending { color: #ff8800; }
.btn-home, .btn-logout {
    margin-top: 25px;
    border-radius: 50px;
    padding: 10px 25px;
    text-decoration: none;
    transition: 0.3s;
}
.btn-home {
    background-color: #1f3c88;
    color: #fff;
}
.btn-home:hover { background-color: #004aad; }
.btn-logout {
    background-color: #dc3545;
    color: #fff;
}
.btn-logout:hover { background-color: #c82333; }
</style>
</head>
<body>
<div class="container">
    <h2>Hello, <?php echo htmlspecialchars($user['name']); ?> 👋</h2>
    <p>Thank you for appearing for your interview at <strong>TechNova Solutions</strong>.</p>
    <p>Your current interview status is:</p>

    <?php if ($status == "Selected"): ?>
        <div class="status selected">✅ Congratulations! You are Selected</div>
        <p>Our HR team will contact you soon with next steps.</p>
    <?php elseif ($status == "Rejected"): ?>
        <div class="status rejected">❌ Sorry, You are Not Selected</div>
        <p>We appreciate your effort. Please apply again in future openings.</p>
    <?php else: ?>
        <div class="status pending">🕓 Your Result is Pending</div>
        <p>Your result is under review. Please check back later.</p>
    <?php endif; ?>

    <a href="index.php" class="btn-home">🏠 Back to Home</a>
    <a href="logout.php" class="btn-logout">🔒 Logout</a>
</div>
</body>
</html>


