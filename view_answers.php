<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

if(!isset($_GET['id'])){
    echo "Candidate ID not specified.";
    exit;
}

$user_id = $_GET['id'];

// Fetch candidate info
$user = $conn->query("SELECT name,email,interview_type FROM users WHERE id=$user_id")->fetch_assoc();

// Fetch all answers of candidate
$answers = $conn->query("SELECT * FROM answers WHERE user_id=$user_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Candidate Answers</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f0f2f5;}
.card{margin:30px auto; max-width:900px; padding:30px; border-radius:15px; box-shadow:0 8px 16px rgba(0,0,0,0.2);}
textarea{width:100%; height:80px; resize:none;}
</style>
</head>
<body>
<div class="card">
<h3 class="text-center mb-3">Answers of <?php echo $user['name']; ?></h3>
<p><strong>Email:</strong> <?php echo $user['email']; ?> | <strong>Interview Type:</strong> <?php echo $user['interview_type']; ?></p>

<table class="table table-bordered">
<thead class="table-dark">
<tr>
<th>#</th>
<th>Question</th>
<th>Answer</th>
<th>Score</th>
<th>Keywords</th>
<th>Grammar</th>
</tr>
</thead>
<tbody>
<?php
$i=1;
while($row = $answers->fetch_assoc()):
?>
<tr>
<td><?php echo $i++; ?></td>
<td><?php echo $row['question']; ?></td>
<td><textarea readonly><?php echo $row['answer']; ?></textarea></td>
<td><?php echo $row['score']; ?></td>
<td><?php echo $row['keywords']; ?></td>
<td><?php echo $row['grammar']; ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<a href="admin_dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>
</body>
</html>
