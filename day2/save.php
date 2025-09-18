<!DOCTYPE html>
<html>
<head>
    <title>Registration Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1 class="mb-4">Review</h1>
        <div class="border p-4 rounded">
            <?php
            
            $title = ($_POST['gender'] == 'Male') ? 'Mr.' : 'Miss';
            
            
            $skills = isset($_POST['skills']) ? implode(', ', $_POST['skills']) : 'None';
            
            
            $file = fopen("db.txt", "a");
            foreach ($_POST as $key => $value) {
                
                
                if (is_array($value)) {
                    fwrite($file, "$key: " . implode(', ', $value) . "\n");
                } else {
                    fwrite($file, "$key: $value\n");
                }
            }
            fclose($file);
            ?>
            
            <p>Thanks <?= $title ?> <?= $_POST['first_name'] ?> <?= $_POST['last_name'] ?></p>
            <p>Please Review Your Information:</p>
            
            <ul class="list-group mb-3">
                <?php
                foreach ($_POST as $key => $value) {
                    if ($key == 'password') continue;
                    
                    if (is_array($value)) {
                        echo "<li class='list-group-item'><strong>$key:</strong> " . implode(', ', $value) . "</li>";
                    } else {
                        echo "<li class='list-group-item'><strong>$key:</strong> $value</li>";
                    }
                }
                ?>
            </ul>
            
            <div class="alert alert-success">
                Your information has been saved!
            </div>
        </div>
    </div>
</body>
</html>