<?php
require 'db_connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $employee = $db->fetchOne('employees', 'image', 'id = ?', [$_GET['id']]);
    
    if ($employee && !empty($employee['image']) && file_exists($employee['image'])) {
        unlink($employee['image']);
    }
    
    $db->delete('employee_skills', 'employee_id = ?', [$_GET['id']]);
    $db->delete('employees', 'id = ?', [$_GET['id']]);
    
    $_SESSION['message'] = "Employee deleted successfully";
}

header("Location: db.php");
exit;
?>