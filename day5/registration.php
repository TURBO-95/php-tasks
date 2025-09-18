<?php
require 'db_connection.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'first_name' => trim($_POST['first_name'] ?? ''),
        'last_name' => trim($_POST['last_name'] ?? ''),
        'username' => trim($_POST['username'] ?? ''),
        'password' => trim($_POST['password'] ?? ''),
        'address' => $_POST['address'] ?? '',
        'country' => $_POST['country'] ?? '',
        'gender' => $_POST['gender'] ?? '',
        'department' => 'OpenSource',
        'verification_code' => $_POST['verification_code'] ?? ''
    ];

    if (empty($data['password'])) {
        $errors['password'] = 'Password is required';
    } elseif (!preg_match('/^(?=(.*[a-zA-Z]){3})(?=(.*[0-9]){3}).{6,}$/', $data['password'])) {
        $errors['password'] = 'Password must contain at least 3 letters and 3 numbers';
    }

    $imagePath = null;
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $data['image'] = $targetPath;
        } else {
            $errors['image'] = 'Failed to upload image';
        }
    }

    if (empty($errors)) {
        try {
            $employee_id = $db->insert('employees', $data);
            
            if (!empty($_POST['skills'])) {
                foreach ($_POST['skills'] as $skill) {
                    $db->insert('employee_skills', [
                        'employee_id' => $employee_id,
                        'skill' => $skill
                    ]);
                }
            }
            
            $success = 'Registration successful! <a href="login.php">Login here</a>';
        } catch (PDOException $e) {
            $errors['general'] = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Registration</h1>
    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errors['general']) ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php else: ?>
        <form method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Country</label>
                        <select name="country" class="form-select" required>
                            <option value="USA">USA</option>
                            <option value="Canada">Canada</option>
                            <option value="UK">UK</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Gender</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" value="Male" required>
                                <label class="form-check-label">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" value="Female">
                                <label class="form-check-label">Female</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                        <?php if (!empty($errors['password'])): ?>
                            <div class="text-danger"><?= $errors['password'] ?></div>
                        <?php endif; ?>
                        <small class="text-muted">Must contain at least 3 letters and 3 numbers</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control" value="OpenSource" readonly>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Skills</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="skills[]" value="PHP">
                    <label class="form-check-label">PHP</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="skills[]" value="J2SE">
                    <label class="form-check-label">J2SE</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="skills[]" value="MySQL">
                    <label class="form-check-label">MySQL</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="skills[]" value="PostgreSQL">
                    <label class="form-check-label">PostgreSQL</label>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Verification Code</label>
                <p>Please insert the code "Sbf8S3a" in the below box</p>
                <input type="text" name="verification_code" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Profile Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <?php if (!empty($errors['image'])): ?>
                    <div class="text-danger"><?= $errors['image'] ?></div>
                <?php endif; ?>
            </div>
            
            <button type="submit" class="btn btn-primary">Register</button>
            <a href="login.php" class="btn btn-link">Already have an account? Login</a>
        </form>
    <?php endif; ?>
</div>
</body>
</html>