<?php
require 'db_connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$employees = $db->fetchAll(
    'employees e LEFT JOIN employee_skills es ON e.id = es.employee_id',
    'e.*, GROUP_CONCAT(es.skill SEPARATOR ", ") as skills',
    '',
    [],
    'e.id'
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Employee Records</h1>
        <div>
            <a href="registration.php" class="btn btn-success">Add New</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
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
                <td><?= htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']) ?></td>
                <td><?= htmlspecialchars($employee['username']) ?></td>
                <td><?= htmlspecialchars($employee['skills'] ?? 'None') ?></td>
                <td>
                    <?php if (!empty($employee['image'])): ?>
                        <img src="<?= htmlspecialchars($employee['image']) ?>" style="width: 50px; height: 50px; object-fit: cover;">
                    <?php endif; ?>
                </td>
                <td>
                    <div class="btn-group">
                        <a href="view.php?id=<?= $employee['id'] ?>" class="btn btn-sm btn-info">View</a>
                        <a href="edit.php?id=<?= $employee['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete.php?id=<?= $employee['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>