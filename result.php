<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$user_query = $conn->prepare("SELECT name, interview_type FROM users WHERE id = ?");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user = $user_query->get_result()->fetch_assoc();
$user_query->close();

// Get score from session (latest test attempt)
$score = isset($_SESSION['last_score']) ? $_SESSION['last_score'] : 0;
$max_score = isset($_SESSION['max_score']) ? $_SESSION['max_score'] : 100;

// Calculate result
$result = ($score >= 60) ? "Selected" : "Rejected";

// Insert new record into results history table
$stmt = $conn->prepare("INSERT INTO results (user_id, score, result, date_taken) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iis", $user_id, $score, $result);
$stmt->execute();
$stmt->close();

// Fetch history of results
$history = $conn->prepare("SELECT score, result, date_taken FROM results WHERE user_id = ? ORDER BY date_taken DESC");
$history->bind_param("i", $user_id);
$history->execute();
$history_result = $history->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Interview Result - TechNova Systems</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f8f9fa; font-family:Arial, sans-serif;}
.container{max-width:800px; margin:80px auto;}
.card{padding:40px; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.1);}
.status{font-size:22px; font-weight:bold; margin-top:20px;}
.selected{color:green;}
.rejected{color:red;}
.pending{color:orange;}
table{margin-top:30px;}
</style>
</head>
<body>
<div class="container">
    <div class="card text-center">
        <h2>Interview Result Summary</h2>
        <p class="mt-3"><strong>Candidate:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
        <p><strong>Interview Type:</strong> <?php echo htmlspecialchars($user['interview_type']); ?></p>
        <p><strong>Score:</strong> <?php echo $score; ?> / <?php echo $max_score; ?></p>

        <div class="status <?php echo ($result == 'Selected') ? 'selected' : 'rejected'; ?>">
            <?php if ($result == 'Selected'): ?>
                🎉 Congratulations! You passed the interview.
            <?php else: ?>
                ❌ Unfortunately, you did not pass. Try again next time!
            <?php endif; ?>
        </div>

        <a href="thankyou.php" class="btn btn-primary mt-4">Continue</a>

        <hr class="mt-5 mb-3">
        <h4>📜 Your Previous Exam History</h4>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    <th>Score</th>
                    <th>Result</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($history_result->num_rows > 0): ?>
                    <?php while($row = $history_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date("d M Y, h:i A", strtotime($row['date_taken'])); ?></td>
                            <td><?php echo $row['score']; ?></td>
                            <td>
                                <?php 
                                    if($row['result'] == 'Selected') 
                                        echo "<span class='badge bg-success'>Selected</span>";
                                    else 
                                        echo "<span class='badge bg-danger'>Rejected</span>";
                                ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3">No previous records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>









