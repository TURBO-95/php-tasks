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

// Get employee data
$stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$_GET['id']]);
$employee = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$employee) {
    header("Location: db.php");
    exit;
}

// Get skills
$skillStmt = $conn->prepare("SELECT skill FROM employee_skills WHERE employee_id = ?");
$skillStmt->execute([$_GET['id']]);
$skills = $skillStmt->fetchAll(PDO::FETCH_COLUMN);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    $password = trim($_POST['password'] ?? '');
    
    // Validate password
    if (empty($password)) {
        $errors['password'] = 'Password is required';
    } elseif (!preg_match('/^(?=(.*[a-zA-Z]){3})(?=(.*[0-9]){3}).{6,}$/', $password)) {
        $errors['password'] = 'Password must contain at least 3 letters and 3 numbers';
    }
    
    try {
        // Handle image upload
        $imagePath = $employee['image'];
        if (!empty($_FILES['image']['name'])) {
            // Delete old image if exists
            if (!empty($employee['image']) && file_exists($employee['image'])) {
                unlink($employee['image']);
            }
            
            // Upload new image
            $uploadDir = 'uploads/';
            $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = $targetPath;
            }
        }
        
        if (empty($errors)) {
            // Update employee
            $stmt = $conn->prepare("
                UPDATE employees SET 
                first_name = ?, last_name = ?, address = ?, country = ?, 
                gender = ?, username = ?, password = ?, department = ?, verification_code = ?, image = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $_POST['first_name'],
                $_POST['last_name'],
                $_POST['address'],
                $_POST['country'],
                $_POST['gender'],
                $_POST['username'],
                $password,
                $_POST['department'],
                $_POST['verification_code'],
                $imagePath,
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
        }
    } catch (PDOException $e) {
        $errors['general'] = 'Error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1 class="mb-4">Edit Employee</h1>
        
        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($errors['general']) ?></div>
        <?php endif; ?>
        
        <form method="post" enctype="multipart/form-data" class="border p-4 rounded">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($employee['first_name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($employee['last_name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($employee['address']) ?>" required>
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
                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($employee['username']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" value="<?= htmlspecialchars($employee['password']) ?>" required>
                        <?php if (!empty($errors['password'])): ?>
                            <div class="text-danger"><?= htmlspecialchars($errors['password']) ?></div>
                        <?php endif; ?>
                        <small class="text-muted">Must contain at least 3 letters and 3 numbers</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control" value="<?= htmlspecialchars($employee['department']) ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Verification Code</label>
                        <input type="text" name="verification_code" class="form-control" value="<?= htmlspecialchars($employee['verification_code']) ?>">
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Profile Image</label>
                <?php if (!empty($employee['image'])): ?>
                    <div class="mb-2">
                        <img src="<?= htmlspecialchars($employee['image']) ?>" alt="Current Image" class="img-thumbnail" style="max-width: 150px;">
                    </div>
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept="image/*">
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