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

$employee = $db->fetchOne('employees', '*', 'id = ?', [$_GET['id']]);
$skills = $db->fetchAll('employee_skills', 'skill', 'employee_id = ?', [$_GET['id']]);

if (!$employee) {
    header("Location: db.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'first_name' => trim($_POST['first_name'] ?? ''),
        'last_name' => trim($_POST['last_name'] ?? ''),
        'username' => trim($_POST['username'] ?? ''),
        'password' => trim($_POST['password'] ?? ''),
        'address' => $_POST['address'] ?? '',
        'country' => $_POST['country'] ?? '',
        'gender' => $_POST['gender'] ?? '',
        'verification_code' => $_POST['verification_code'] ?? ''
    ];

    if (!empty($_FILES['image']['name'])) {
        if (!empty($employee['image']) && file_exists($employee['image'])) {
            unlink($employee['image']);
        }
        
        $uploadDir = 'uploads/';
        $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $data['image'] = $targetPath;
        }
    }

    try {
        $db->update(
            'employees', 
            $data, 
            'id = :id', 
            ['id' => $_GET['id']]
        );
    
        // Delete existing skills
        $db->delete('employee_skills', 'employee_id = :id', ['id' => $_GET['id']]);
    
        // Insert new skills
        if (!empty($_POST['skills'])) {
            foreach ($_POST['skills'] as $skill) {
                $db->insert('employee_skills', [
                    'employee_id' => $_GET['id'],
                    'skill' => $skill
                ]);
            }
        }
    
        header("Location: view.php?id=" . $_GET['id']);
        exit;
    } catch (PDOException $e) {
        $error = "Error updating employee: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Employee</h1>
        <a href="db.php" class="btn btn-secondary">Back</a>
    </div>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <form method="post" enctype="multipart/form-data" class="border p-4 rounded">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control" 
                           value="<?= htmlspecialchars($employee['first_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control" 
                           value="<?= htmlspecialchars($employee['last_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control" 
                           value="<?= htmlspecialchars($employee['address']) ?>" required>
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
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" value="Male" 
                                   <?= $employee['gender'] == 'Male' ? 'checked' : '' ?> required>
                            <label class="form-check-label">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" value="Female" 
                                   <?= $employee['gender'] == 'Female' ? 'checked' : '' ?>>
                            <label class="form-check-label">Female</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" 
                           value="<?= htmlspecialchars($employee['username']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" 
                           value="<?= htmlspecialchars($employee['password']) ?>" required>
                    <small class="text-muted">Must contain at least 3 letters and 3 numbers</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Department</label>
                    <input type="text" name="department" class="form-control" 
                           value="<?= htmlspecialchars($employee['department']) ?>" readonly>
                </div>
            </div>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Skills</label>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="skills[]" value="PHP" 
                       <?= in_array('PHP', $skills) ? 'checked' : '' ?>>
                <label class="form-check-label">PHP</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="skills[]" value="J2SE" 
                       <?= in_array('J2SE', $skills) ? 'checked' : '' ?>>
                <label class="form-check-label">J2SE</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="skills[]" value="MySQL" 
                       <?= in_array('MySQL', $skills) ? 'checked' : '' ?>>
                <label class="form-check-label">MySQL</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="skills[]" value="PostgreSQL" 
                       <?= in_array('PostgreSQL', $skills) ? 'checked' : '' ?>>
                <label class="form-check-label">PostgreSQL</label>
            </div>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Verification Code</label>
            <input type="text" name="verification_code" class="form-control" 
                   value="<?= htmlspecialchars($employee['verification_code']) ?>">
        </div>
        
        <div class="mb-3">
            <label class="form-label">Profile Image</label>
            <?php if (!empty($employee['image'])): ?>
                <div class="mb-2">
                    <img src="<?= htmlspecialchars($employee['image']) ?>" class="img-thumbnail" style="max-width: 150px;">
                </div>
            <?php endif; ?>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="db.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>