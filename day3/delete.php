<?php
require 'db_connection.php';

if (isset($_GET['id'])) {
    try {
        
        $conn->prepare("DELETE FROM employee_skills WHERE employee_id = ?")->execute([$_GET['id']]);
        
        
        $conn->prepare("DELETE FROM employees WHERE id = ?")->execute([$_GET['id']]);
    } catch (PDOException $e) {
        die("Error deleting employee: " . $e->getMessage());
    }
}

header("Location: db.php");
exit;
?>