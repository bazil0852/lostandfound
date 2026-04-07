<?php
$conn = new mysqli("localhost", "root", "", "lost_found_system");
if ($conn->connect_error) {
    die("Connection failed");
}
?>
