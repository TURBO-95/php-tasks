<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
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
        
        // Get employees data
        $stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$employee) {
            header("Location: db.php");
            exit;
        }
        
        // Get employee_skills
        $skillStmt = $conn->prepare("SELECT skill FROM employee_skills WHERE employee_id = ?");
        $skillStmt->execute([$_GET['id']]);
        $skills = $skillStmt->fetchAll(PDO::FETCH_COLUMN);
        
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Update employees
                $stmt = $conn->prepare("
                    UPDATE employees SET 
                    first_name = ?, last_name = ?, address = ?, country = ?, 
                    gender = ?, username = ?, password = ?, department = ?, verification_code = ?
                    WHERE id = ?
                ");
                
                $stmt->execute([
                    $_POST['first_name'],
                    $_POST['last_name'],
                    $_POST['address'],
                    $_POST['country'],
                    $_POST['gender'],
                    $_POST['username'],
                    $_POST['password'],
                    $_POST['department'],
                    $_POST['verification_code'],
                    $_GET['id']
                ]);
                
                // Update skills
                $conn->prepare("DELETE FROM employee_skills WHERE employee_id = ?")->execute([$_GET['id']]);
                
                if (!empty($_POST['skills'])) {
                    $skillStmt = $conn->prepare("INSERT INTO employee_skills (employee_id, skill) VALUES (?, ?)");
                    foreach ($_POST['skills'] as $skill) {
                        $skillStmt->execute([$_GET['id'], $skill]);
                    }
                }
                
                header("Location: db.php?success=1");
                exit;
            } catch (PDOException $e) {
                echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
            }
        }
        ?>
        
        <h1 class="mb-4">Edit Employee</h1>
        
        <form method="post" class="border p-4 rounded">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control" value="<?= $employee['first_name'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" value="<?= $employee['last_name'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" value="<?= $employee['address'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Country</label>
                        <select name="country" class="form-select" required>
                            <option value="USA" <?= $employee['country'] == 'USA' ? 'selected' : '' ?>>USA</option>
                            <option value="Canada" <?= $employee['country'] == 'Canada' ? 'selected' : '' ?>>Canada</option>
                            <option value="UK" <?= $employee['country'] == 'UK' ? 'selected' : '' ?>>UK</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Gender</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" value="Male" <?= $employee['gender'] == 'Male' ? 'checked' : '' ?> required>
                            <label class="form-check-label">Male</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" value="Female" <?= $employee['gender'] == 'Female' ? 'checked' : '' ?>>
                            <label class="form-check-label">Female</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= $employee['username'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" value="<?= $employee['password'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control" value="<?= $employee['department'] ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Verification Code</label>
                        <input type="text" name="verification_code" class="form-control" value="<?= $employee['verification_code'] ?>">
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Skills</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="skills[]" value="PHP" <?= in_array('PHP', $skills) ? 'checked' : '' ?>>
                    <label class="form-check-label">PHP</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="skills[]" value="J2SE" <?= in_array('J2SE', $skills) ? 'checked' : '' ?>>
                    <label class="form-check-label">J2SE</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="skills[]" value="MySQL" <?= in_array('MySQL', $skills) ? 'checked' : '' ?>>
                    <label class="form-check-label">MySQL</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="skills[]" value="PostgreSQL" <?= in_array('PostgreSQL', $skills) ? 'checked' : '' ?>>
                    <label class="form-check-label">PostgreSQL</label>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="db.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>