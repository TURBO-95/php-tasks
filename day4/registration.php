<?php
require 'db_connection.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Validate password
    if (empty($password)) {
        $errors['password'] = 'Password is required';
    } elseif (!preg_match('/^(?=(.*[a-zA-Z]){3})(?=(.*[0-9]){3}).{6,}$/', $password)) {
        $errors['password'] = 'Password must contain at least 3 letters and 3 numbers';
    }
    
    // Handle file upload
    $imagePath = null;
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = $targetPath;
        } else {
            $errors['image'] = 'Failed to upload image';
        }
    }
    
    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("INSERT INTO employees 
                (first_name, last_name, address, country, gender, username, password, department, verification_code, image) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([
                $first_name,
                $last_name,
                $_POST['address'],
                $_POST['country'],
                $_POST['gender'],
                $username,
                $password,
                $_POST['department'],
                $_POST['verification_code'],
                $imagePath
            ]);
            
            // Handle skills
            if (!empty($_POST['skills'])) {
                $employee_id = $conn->lastInsertId();
                $skillStmt = $conn->prepare("INSERT INTO employee_skills (employee_id, skill) VALUES (?, ?)");
                
                foreach ($_POST['skills'] as $skill) {
                    $skillStmt->execute([$employee_id, $skill]);
                }
            }
            
            $success = 'Registration successful! You can now <a href="login.php">login</a>.';
        } catch (PDOException $e) {
            $errors['general'] = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1 class="mb-4">Registration</h1>
        
        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($errors['general']) ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php else: ?>
            <form action="registration.php" method="post" enctype="multipart/form-data" class="border p-4 rounded">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Country</label>
                            <select name="country" class="form-select" required>
                                <option value="">Select Country</option>
                                <option value="USA" <?= ($_POST['country'] ?? '') == 'USA' ? 'selected' : '' ?>>USA</option>
                                <option value="Canada" <?= ($_POST['country'] ?? '') == 'Canada' ? 'selected' : '' ?>>Canada</option>
                                <option value="UK" <?= ($_POST['country'] ?? '') == 'UK' ? 'selected' : '' ?>>UK</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Gender</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" value="Male" <?= ($_POST['gender'] ?? '') == 'Male' ? 'checked' : '' ?> required>
                                <label class="form-check-label">Male</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" value="Female" <?= ($_POST['gender'] ?? '') == 'Female' ? 'checked' : '' ?>>
                                <label class="form-check-label">Female</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                            <?php if (!empty($errors['password'])): ?>
                                <div class="text-danger"><?= htmlspecialchars($errors['password']) ?></div>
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
                        <input class="form-check-input" type="checkbox" name="skills[]" value="PHP" <?= in_array('PHP', $_POST['skills'] ?? []) ? 'checked' : '' ?>>
                        <label class="form-check-label">PHP</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skills[]" value="J2SE" <?= in_array('J2SE', $_POST['skills'] ?? []) ? 'checked' : '' ?>>
                        <label class="form-check-label">J2SE</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skills[]" value="MySQL" <?= in_array('MySQL', $_POST['skills'] ?? []) ? 'checked' : '' ?>>
                        <label class="form-check-label">MySQL</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skills[]" value="PostgreSQL" <?= in_array('PostgreSQL', $_POST['skills'] ?? []) ? 'checked' : '' ?>>
                        <label class="form-check-label">PostgreSQL</label>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Verification Code</label>
                    <p>Please insert the code "Sbf8S3a" in the below box</p>
                    <input type="text" name="verification_code" class="form-control" value="<?= htmlspecialchars($_POST['verification_code'] ?? '') ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Profile Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <?php if (!empty($errors['image'])): ?>
                        <div class="text-danger"><?= htmlspecialchars($errors['image']) ?></div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>