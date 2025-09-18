<!DOCTYPE html>
<html>
<head>
    <title>Registration Confirmation</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; }
        .info-item { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>Review</h1>
    
    <?php
    
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $department = $_POST['department'];
    
    
    $skills = "None";
    if(isset($_POST['skills'])) {
        $skillsArray = $_POST['skills'];
        $skills = implode(", ", $skillsArray);
    }
    
    
    $title = ($gender == "Male") ? "Mr." : "Miss";
    ?>
    
    <div class="info-item">Thanks <?php echo $title; ?> <?php echo $firstName . " " . $lastName; ?></div>
    <div class="info-item">Please Review Your Information:</div>
    
    <div class="info-item"><strong>Name:</strong> <?php echo $firstName . " " . $lastName; ?></div>
    <div class="info-item"><strong>Address:</strong> <?php echo $address; ?></div>
    <div class="info-item"><strong>Your Skills:</strong> <?php echo $skills; ?></div>
    <div class="info-item"><strong>Department:</strong> <?php echo $department; ?></div>
    
    <h3>What we received in $_POST:</h3>
    <pre><?php print_r($_POST); ?></pre>
</body>
</html>