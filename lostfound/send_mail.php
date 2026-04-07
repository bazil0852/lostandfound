<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    header("Location: index.php");
    exit;
}

if(!isset($_GET['id']) || !isset($_GET['match_id'])){
    header("Location: admin.php");
    exit;
}

$id = intval($_GET['id']);
$match_id = intval($_GET['match_id']);

/* Get both items */
$q1 = $conn->query("SELECT * FROM items WHERE id='$id'");
$q2 = $conn->query("SELECT * FROM items WHERE id='$match_id'");

$item1 = $q1->fetch_assoc();  // Selected item
$item2 = $q2->fetch_assoc();  // Matched item

if(!$item1 || !$item2){
    header("Location: admin.php");
    exit;
}

$type = $item1['status']; // lost OR found

/* Prepare correct default message */

if($type == "lost"){
    // Lost user → item found

    $to_email = $item1['contact_email'];

    $subject = "Your Item Has Been Found";

    $message = "{$item1['item_name']} ({$item1['description']}) has been recovered from {$item2['location']}.

To collect it, please get in touch with {$item2['contact_email']}.";
}
else{
    // Found reporter → owner identified

    $to_email = $item1['contact_email'];

    $subject = "Owner Identified";

    $message = "You reported {$item1['item_name']} ({$item1['description']}) from {$item1['location']}.

The rightful owner has been identified as {$item2['contact_email']}.

Please return the item to the owner. For more details, contact them directly.";
}


/* Send mail only when admin clicks SEND */
if(isset($_POST['send'])){

    $to = $_POST['to'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $headers = "From: admin@yourcollege.com\r\n";
    $headers .= "Reply-To: admin@yourcollege.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    if(mail($to, $subject, $message, $headers)){
        echo "<script>alert('Email Sent Successfully'); window.location='admin.php';</script>";
        exit;
    } else {
        echo "<script>alert('Failed to Send Email');</script>";
    }
}
?>
