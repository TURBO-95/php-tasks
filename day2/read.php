<!DOCTYPE html>
<html>
<head>
    <title>Registered Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1 class="mb-4">Registered Users</h1>
        <table class="table">
            <thead>
                <tr>
                    <th>first_name</th>
                    <th>last_name</th>
                    <th>address</th>
                    <th>country</th>
                    <th>gender</th>
                    <th>skills</th>
                    <th>username</th>
                    <th>password</th>
                    <th>department</th>
                    <th>verification_code</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $file = file("db.txt");
                $currentUser = [];
                
                foreach ($file as $line) {
                    $line = trim($line);
                    if (empty($line)) continue;
                    
                    $parts = explode(": ", $line, 2);
                    if (count($parts) === 2) {
                        $currentUser[$parts[0]] = $parts[1];
                    }
                    
                    if (count($currentUser) === 10) {
                        echo "<tr>";
                        echo "<td>".$currentUser['first_name']."</td>";
                        echo "<td>".$currentUser['last_name']."</td>";
                        echo "<td>".$currentUser['address']."</td>";
                        echo "<td>".$currentUser['country']."</td>";
                        echo "<td>".$currentUser['gender']."</td>";
                        echo "<td>".$currentUser['skills']."</td>";
                        echo "<td>".$currentUser['username']."</td>";
                        echo "<td>".$currentUser['password']."</td>";
                        echo "<td>".$currentUser['department']."</td>";
                        echo "<td>".$currentUser['verification_code']."</td>";
                        echo "</tr>";
                        $currentUser = [];
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>