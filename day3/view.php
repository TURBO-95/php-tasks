<!DOCTYPE html>
<html>
<head>
    <title>View Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <?php
        require 'db_connection.php';
        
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
        
        <h1 class="mb-4">Employee Details</h1>
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?= $employee['first_name'] ?> <?= $employee['last_name'] ?></h5>
                <div class="row mt-4">
                    <div class="col-md-6">
                        <p><strong>ID:</strong> <?= $employee['id'] ?></p>
                        <p><strong>Address:</strong> <?= $employee['address'] ?></p>
                        <p><strong>Country:</strong> <?= $employee['country'] ?></p>
                        <p><strong>Gender:</strong> <?= $employee['gender'] ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Username:</strong> <?= $employee['username'] ?></p>
                        <p><strong>Department:</strong> <?= $employee['department'] ?></p>
                        <p><strong>Verification Code:</strong> <?= $employee['verification_code'] ?></p>
                        <p><strong>Skills:</strong> <?= $employee['skills'] ?? 'None' ?></p>
                    </div>
                </div>
                <a href="db.php" class="btn btn-primary mt-3">Back to List</a>
            </div>
        </div>
    </div>
</body>
</html>