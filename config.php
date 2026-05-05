<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// InfinityFree MySQL details
$host = "sql110.infinityfree.com";
$username = "if0_41656937";
$password = "Babyqwert";  // yahan apna cPanel password dalna hai
$database = "if0_41656937_todo_db";       // agar different ho to phpMyAdmin se check karo

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>