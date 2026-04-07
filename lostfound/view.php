<?php
session_start();
include 'db.php';
$user=$_SESSION['user'];

$res=$conn->query("SELECT * FROM items WHERE user_id='$user[id]'");

while($row=$res->fetch_assoc()){
echo $row['item_name']." - ".$row['status']."<br>";
}
?>
