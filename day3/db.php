<!DOCTYPE html>
<html>
<head>
    <title>Employee Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <?php
        require 'db_connection.php';
        
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $stmt = $conn->prepare("INSERT INTO employees 
                    (first_name, last_name, address, country, gender, username, password, department, verification_code) 
                    VALUES 
                    (:first_name, :last_name, :address, :country, :gender, :username, :password, :department, :verification_code)");
                
                $stmt->execute([
                    ':first_name' => $_POST['first_name'],
                    ':last_name' => $_POST['last_name'],
                    ':address' => $_POST['address'],
                    ':country' => $_POST['country'],
                    ':gender' => $_POST['gender'],
                    ':username' => $_POST['username'],
                    ':password' => $_POST['password'],
                    ':department' => $_POST['department'],
                    ':verification_code' => $_POST['verification_code']
                ]);
                
                // Handle skills
                if (!empty($_POST['skills'])) {
                    $employee_id = $conn->lastInsertId();
                    $skillStmt = $conn->prepare("INSERT INTO employee_skills (employee_id, skill) VALUES (:employee_id, :skill)");
                    
                    foreach ($_POST['skills'] as $skill) {
                        $skillStmt->execute([
                            ':employee_id' => $employee_id,
                            ':skill' => $skill
                        ]);
                    }
                }
                
                echo '<div class="alert alert-success">Employee added successfully!</div>';
            } catch (PDOException $e) {
                echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
            }
        }
        
        // Get all employees with their skills
        $stmt = $conn->query("
            SELECT e.*, GROUP_CONCAT(es.skill SEPARATOR ', ') as skills 
            FROM employees e
            LEFT JOIN employee_skills es ON e.id = es.employee_id
            GROUP BY e.id
        ");
        $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        
        <h1 class="mb-4">Employee Records</h1>
        
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Username</th>
                    <th>Skills</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($employees as $employee): ?>
                <tr>
                    <td><?= $employee['id'] ?></td>
                    <td><?= $employee['first_name'] ?></td>
                    <td><?= $employee['last_name'] ?></td>
                    <td><?= $employee['username'] ?></td>
                    <td><?= $employee['skills'] ?? 'None' ?></td>
                    <td>
                        <a href="view.php?id=<?= $employee['id'] ?>" class="btn btn-info btn-sm">View</a>
                        <a href="edit.php?id=<?= $employee['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $employee['id'] ?>" class="btn btn-danger btn-sm" 
                           onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <a href="registration.php" class="btn btn-primary">Add New Employee</a>
    </div>
</body>
</html>