<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

// Handle role selection
if(isset($_POST['select_role'])){
    $_SESSION['interview_role'] = $_POST['role'];
    header("Location: questions.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f5f7fa;}
.card{margin:50px auto; max-width:600px; padding:30px; border-radius:15px; box-shadow:0 8px 16px rgba(0,0,0,0.2);}
</style>
</head>
<body>
<div class="card">
  <h3 class="text-center mb-3">Welcome, <?php echo $name; ?>!</h3>
  <p class="text-center">Select your Interview Role to begin:</p>
  <form method="POST">
    <select class="form-select mb-3" name="role" required>
      <option value="" disabled selected>Choose Role</option>
      <option value="HR">HR</option>
      <option value="Manager">Manager</option>
      <option value="Software Developer">Software Developer</option>
      <option value="Tester">Tester</option>
      <option value="Designer">Designer</option>
      <option value="Marketing">Marketing</option>
    </select>
    <button type="submit" name="select_role" class="btn btn-primary w-100">Start Interview</button>
  </form>
  <a href="logout.php" class="btn btn-danger mt-3 w-100">Logout</a>
</div>
</body>
</html>

