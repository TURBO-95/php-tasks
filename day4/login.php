<!DOCTYPE html>
<html>
<head>
    <title>Employee Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Employee Login</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        require 'db_connection.php';
                        
                        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                            $username = trim($_POST['username'] ?? '');
                            $password = trim($_POST['password'] ?? '');
                            
                            $errors = [];
                            
                            if (empty($username)) {
                                $errors[] = "Username is required";
                            }
                            
                            if (empty($password)) {
                                $errors[] = "Password is required";
                            } elseif (!preg_match('/^(?=(.*[a-zA-Z]){3})(?=(.*[0-9]){3}).{6,}$/', $password)) {
                                $errors[] = "Password must contain at least 3 letters and 3 numbers";
                            }
                            
                            if (empty($errors)) {
                                try {
                                    $stmt = $conn->prepare("SELECT * FROM employees WHERE username = ?");
                                    $stmt->execute([$username]);
                                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                                    
                                    if ($user && $password === $user['password']) {
                                        session_start();
                                        $_SESSION['user_id'] = $user['id'];
                                        $_SESSION['username'] = $user['username'];
                                        header("Location: db.php");
                                        exit;
                                    } else {
                                        $errors[] = "Invalid username or password";
                                    }
                                } catch (PDOException $e) {
                                    $errors[] = "Database error: " . $e->getMessage();
                                }
                            }
                            
                            if (!empty($errors)) {
                                echo '<div class="alert alert-danger">';
                                foreach ($errors as $error) {
                                    echo htmlspecialchars($error) . '<br>';
                                }
                                echo '</div>';
                            }
                        }
                        ?>
                        
                        <form action="login.php" method="post">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" 
                                       placeholder="Enter your username">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Enter your password">
                                <small class="text-muted">Must contain at least 3 letters and 3 numbers</small>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary" name="login">Login</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <p>Don't have an account? <a href="registration.php">Register here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>