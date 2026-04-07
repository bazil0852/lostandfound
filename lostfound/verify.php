<?php
session_start();
include 'db.php';

// Only admin
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    header("Location: index.php");
    exit;
}

// Get report ID
$id = $_GET['id'];

// Update verification status to 'verified'
$conn->query("UPDATE items SET verification_status='verified' WHERE id=$id");

// Go back to admin page
header("Location: admin.php");
?>
