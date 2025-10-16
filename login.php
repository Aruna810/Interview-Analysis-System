<?php
session_start();
include 'config.php';
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            header("Location: dashboard.php");
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Email not registered!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background: linear-gradient(to right,#fc5c7d,#6a82fb); height:100vh; display:flex; justify-content:center; align-items:center; color:white;}
.card{padding:30px; border-radius:15px; box-shadow:0 8px 16px rgba(0,0,0,0.3);}
button{width:100%;}
</style>
</head>
<body>
<div class="card">
  <h3 class="text-center mb-3">Login</h3>
  <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
  <form method="POST">
    <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
    <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
    <button type="submit" name="login" class="btn btn-light">Login</button>
  </form>
  <p class="mt-3 text-center">Don't have account? <a href="register.php" class="text-warning">Register</a></p>
</div>
</body>
</html>
