<?php
require 'db_connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: db.php");
    exit;
}

$employee = $db->fetchOne(
    'employees e LEFT JOIN employee_skills es ON e.id = es.employee_id',
    'e.*, GROUP_CONCAT(es.skill SEPARATOR ", ") as skills',
    'e.id = ?',
    [$_GET['id']]
);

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
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Employee Details</h1>
        <a href="db.php" class="btn btn-secondary">Back</a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php if (!empty($employee['image'])): ?>
                <div class="text-center mb-4">
                    <img src="<?= htmlspecialchars($employee['image']) ?>" class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                </div>
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-6">
                    <h5>Personal Information</h5>
                    <p><strong>Name:</strong> <?= htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']) ?></p>
                    <p><strong>Gender:</strong> <?= htmlspecialchars($employee['gender']) ?></p>
                    <p><strong>Address:</strong> <?= htmlspecialchars($employee['address']) ?></p>
                    <p><strong>Country:</strong> <?= htmlspecialchars($employee['country']) ?></p>
                </div>
                <div class="col-md-6">
                    <h5>Professional Information</h5>
                    <p><strong>Username:</strong> <?= htmlspecialchars($employee['username']) ?></p>
                    <p><strong>Department:</strong> <?= htmlspecialchars($employee['department']) ?></p>
                    <p><strong>Skills:</strong> <?= htmlspecialchars($employee['skills'] ?? 'None') ?></p>
                    <p><strong>Verification Code:</strong> <?= htmlspecialchars($employee['verification_code']) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>