<?php
session_start();
include 'config.php';

// Ensure only logged-in admins can access
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// =========================
// Update candidate result
// =========================
if (isset($_GET['action']) && isset($_GET['id'])) {
    $user_id = intval($_GET['id']);
    $result = ($_GET['action'] === 'Selected') ? 'Selected' : 'Rejected';

    // Secure insert or update
    $stmt = $conn->prepare("INSERT INTO results (user_id, result) VALUES (?, ?) 
                            ON DUPLICATE KEY UPDATE result = ?");
    $stmt->bind_param("iss", $user_id, $result, $result);
    $stmt->execute();
    $stmt->close();

    $msg = "Candidate #$user_id marked as $result.";
}

// =========================
// Fetch all candidates
// =========================
$candidates = $conn->query("
    SELECT u.id, u.name, u.email, u.interview_type, r.result 
    FROM users u 
    LEFT JOIN results r ON u.id = r.user_id 
    ORDER BY u.id ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f0f2f5; }
.container { background:white; padding:30px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
h3 { text-align:center; margin-bottom:25px; }
table { box-shadow:0 8px 16px rgba(0,0,0,0.1); }
</style>
<script>
function confirmAction(action, name){
    return confirm(`Are you sure you want to ${action} ${name}?`);
}
</script>
</head>
<body>
<div class="container mt-5">
    <h3>Admin Dashboard</h3>

    <?php if (isset($msg)): ?>
        <div class="alert alert-success"><?php echo $msg; ?></div>
    <?php endif; ?>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Interview Type</th>
                <th>Result</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $candidates->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['interview_type']); ?></td>
                <td>
                    <?php
                        if ($row['result'] === 'Selected') {
                            echo "<span class='badge bg-success'>Selected</span>";
                        } elseif ($row['result'] === 'Rejected') {
                            echo "<span class='badge bg-danger'>Rejected</span>";
                        } else {
                            echo "<span class='badge bg-secondary'>Pending</span>";
                        }
                    ?>
                </td>
                <td>
                    <a href="?action=Selected&id=<?php echo $row['id']; ?>" 
                       class="btn btn-success btn-sm"
                       onclick="return confirmAction('Select', '<?php echo addslashes($row['name']); ?>')">
                       Select
                    </a>

                    <a href="?action=Rejected&id=<?php echo $row['id']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirmAction('Reject', '<?php echo addslashes($row['name']); ?>')">
                       Reject
                    </a>

                    <a href="view_answers.php?id=<?php echo $row['id']; ?>" 
                       class="btn btn-info btn-sm">
                       View Answers
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <a href="admin_logout.php" class="btn btn-secondary mt-3">Logout</a>
</div>
</body>
</html>





