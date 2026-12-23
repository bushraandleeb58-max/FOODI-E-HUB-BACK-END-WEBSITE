<?php
session_start();

// Check if admin is logged in securely
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Database Connection
$conn = mysqli_connect("localhost", "root", "", "foodiehub");
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Check if ID and type are passed via URL
if (isset($_GET['id']) && isset($_GET['type'])) {
    $id = intval($_GET['id']);
    $type = trim($_GET['type']);

    if ($type === 'message') {
        // Delete Contact Message
        $sql = "DELETE FROM contact_messages WHERE id = $id";
        mysqli_query($conn, $sql);
        header("Location: admin_dashboard.php?tab=messages");
        exit();
    } 
    elseif ($type === 'dish') {
        // Delete Featured Dish
        $sql = "DELETE FROM featured_dishes WHERE id = $id";
        mysqli_query($conn, $sql);
        header("Location: admin_dashboard.php?tab=dishes");
        exit();
    }
}

// Agar koi ghalat link se aaye toh wapas dashboard bhej dein
header("Location: admin_dashboard.php");
exit();
?>