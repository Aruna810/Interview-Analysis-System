<?php
include 'config.php';
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name,email,password) VALUES ('$name','$email','$password')";
    if($conn->query($sql)){
        echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
    } else {
        echo "Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background: linear-gradient(to right,#6a11cb,#2575fc); height:100vh; display:flex; justify-content:center; align-items:center; color:white;}
.card{padding:30px; border-radius:15px; box-shadow:0 8px 16px rgba(0,0,0,0.3);}
button{width:100%;}
</style>
</head>
<body>
<div class="card">
  <h3 class="text-center mb-3">Register</h3>
  <form method="POST">
    <div class="mb-3"><input type="text" name="name" class="form-control" placeholder="Full Name" required></div>
    <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
    <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
    <button type="submit" name="register" class="btn btn-light">Register</button>
  </form>
  <p class="mt-3 text-center">Already have account? <a href="login.php" class="text-warning">Login</a></p>
</div>
</body>
</html>
