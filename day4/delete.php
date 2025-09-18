<?php
require 'db_connection.php';
session_start();

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    try {
        // First delete the image if exists
        $stmt = $conn->prepare("SELECT image FROM employees WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($employee && !empty($employee['image']) && file_exists($employee['image'])) {
            unlink($employee['image']);
        }
        
        // Delete from employee_skills
        $conn->prepare("DELETE FROM employee_skills WHERE employee_id = ?")->execute([$_GET['id']]);
        
        // Delete from employees
        $conn->prepare("DELETE FROM employees WHERE id = ?")->execute([$_GET['id']]);
    } catch (PDOException $e) {
        die("Error deleting employee: " . $e->getMessage());
    }
}

header("Location: db.php");
exit;
?>