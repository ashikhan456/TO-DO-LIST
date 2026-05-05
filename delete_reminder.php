<?php
session_start();
require_once 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])) {
    $reminder_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // First get task_id from reminder
    $get_sql = "SELECT task_id FROM reminders WHERE reminder_id = $reminder_id";
    $result = mysqli_query($conn, $get_sql);
    $reminder = mysqli_fetch_assoc($result);
    $task_id = $reminder['task_id'];
    
    // Delete the reminder
    $sql = "DELETE FROM reminders WHERE reminder_id = $reminder_id AND user_id = $user_id";
    if(mysqli_query($conn, $sql)) {
        // Check if task has any other reminders
        $check_sql = "SELECT COUNT(*) as count FROM reminders WHERE task_id = $task_id";
        $check_result = mysqli_query($conn, $check_sql);
        $check = mysqli_fetch_assoc($check_result);
        
        // If no reminders left, update task
        if($check['count'] == 0) {
            $update_sql = "UPDATE tasks SET has_reminder = 0, reminder_time = NULL 
                          WHERE task_id = $task_id";
            mysqli_query($conn, $update_sql);
        }
        
        header("Location: dashboard.php?reminder_deleted=success");
    } else {
        die("Error: " . mysqli_error($conn));
    }
} else {
    header("Location: dashboard.php");
}
?>