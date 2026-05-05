<?php
session_start();
require_once 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $task_title = mysqli_real_escape_string($conn, $_POST['task_title']);
    $category = $_POST['category'];
$_SESSION['last_category'] = $category;
    
    // ✅ FIX: Automatically set today's date if no date provided
    if(isset($_POST['due_date']) && !empty($_POST['due_date'])) {
        $due_date = $_POST['due_date'];
    } else {
        $due_date = date('Y-m-d'); // Today's date automatically
    }
    
    $user_id = $_SESSION['user_id'];
    
    $sql = "INSERT INTO tasks (task_title, due_date, user_id, status) 
            VALUES ('$task_title', '$due_date', $user_id, 'pending')";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: dashboard.php?task_added=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>