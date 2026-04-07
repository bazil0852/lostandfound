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

// Delete report from database
$conn->query("DELETE FROM items WHERE id=$id");

// Go back to admin page
header("Location: admin.php");
?>
