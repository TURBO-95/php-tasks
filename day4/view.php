<?php
require 'db_connection.php';
session_start();

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: db.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT e.*, GROUP_CONCAT(es.skill SEPARATOR ', ') as skills 
    FROM employees e
    LEFT JOIN employee_skills es ON e.id = es.employee_id
    WHERE e.id = ?
    GROUP BY e.id
");
$stmt->execute([$_GET['id']]);
$employee = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$employee) {
    header("Location: db.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1 class="mb-4">Employee Details</h1>
        
        <div class="card">
            <div class="card-body">
                <?php if (!empty($employee['image'])): ?>
                    <div class="text-center mb-3">
                        <img src="<?= htmlspecialchars($employee['image']) ?>" alt="Profile Image" class="img-thumbnail" style="max-width: 200px;">
                    </div>
                <?php endif; ?>
                
                <h5 class="card-title"><?= htmlspecialchars($employee['first_name']) ?> <?= htmlspecialchars($employee['last_name']) ?></h5>
                <div class="row mt-4">
                    <div class="col-md-6">
                        <p><strong>ID:</strong> <?= htmlspecialchars($employee['id']) ?></p>
                        <p><strong>Address:</strong> <?= htmlspecialchars($employee['address']) ?></p>
                        <p><strong>Country:</strong> <?= htmlspecialchars($employee['country']) ?></p>
                        <p><strong>Gender:</strong> <?= htmlspecialchars($employee['gender']) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Username:</strong> <?= htmlspecialchars($employee['username']) ?></p>
                        <p><strong>Department:</strong> <?= htmlspecialchars($employee['department']) ?></p>
                        <p><strong>Verification Code:</strong> <?= htmlspecialchars($employee['verification_code']) ?></p>
                        <p><strong>Skills:</strong> <?= htmlspecialchars($employee['skills'] ?? 'None') ?></p>
                    </div>
                </div>
                <a href="db.php" class="btn btn-primary mt-3">Back to List</a>
            </div>
        </div>
    </div>
</body>
</html>