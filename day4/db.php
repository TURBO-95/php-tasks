<?php
require 'db_connection.php';
session_start();

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get all employees
$stmt = $conn->query("
    SELECT e.*, GROUP_CONCAT(es.skill SEPARATOR ', ') as skills 
    FROM employees e
    LEFT JOIN employee_skills es ON e.id = es.employee_id
    GROUP BY e.id
");
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1 class="mb-4">Employee Records</h1>
        
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Username</th>
                    <th>Skills</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($employees as $employee): ?>
                <tr>
                    <td><?= htmlspecialchars($employee['id']) ?></td>
                    <td><?= htmlspecialchars($employee['first_name']) ?></td>
                    <td><?= htmlspecialchars($employee['last_name']) ?></td>
                    <td><?= htmlspecialchars($employee['username']) ?></td>
                    <td><?= htmlspecialchars($employee['skills'] ?? 'None') ?></td>
                    <td>
                        <?php if ($employee['image']): ?>
                            <img src="<?= htmlspecialchars($employee['image']) ?>" alt="Employee Image" style="width: 100px;">
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="view.php?id=<?= $employee['id'] ?>" class="btn btn-info btn-sm">View</a>
                        <a href="edit.php?id=<?= $employee['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $employee['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <a href="registration.php" class="btn btn-secondary">Register New User</a>
        <a href="login.php" class="btn btn-outline-primary">Logout</a>
    </div>
</body>
</html>