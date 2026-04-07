<?php
include 'db.php';

header('Content-Type: application/json');

$id = intval($_GET['id']);
$match_id = intval($_GET['match_id']);

$q1 = $conn->query("
SELECT items.*, users.email as user_email 
FROM items 
JOIN users ON items.user_id = users.id 
WHERE items.id = $id
");

$q2 = $conn->query("
SELECT items.*, users.email as user_email 
FROM items 
JOIN users ON items.user_id = users.id 
WHERE items.id = $match_id
");

if(!$q1 || !$q2){
    echo json_encode(["error"=>"Query failed"]);
    exit;
}

$item1 = $q1->fetch_assoc();
$item2 = $q2->fetch_assoc();

if(!$item1 || !$item2){
    echo json_encode(["error"=>"Data not found"]);
    exit;
}

/* ===============================
   DETERMINE LOST & FOUND
================================= */

if(strtolower($item1['status']) == 'lost'){

    // item1 = LOST
    $lost_id = $item1['id'];
    $found_id = $item2['id'];

    $lost_email = $item1['contact_email'];
    $found_email = $item2['contact_email'];

    $lost_subject = "Your Reported Item Has Been Found";
    $lost_message = "Dear User,\n\nWe are pleased to inform you that your reported item, \"{$item1['item_name']}\" has been found at {$item2['location']}.\n\nYou may contact the finder at {$item2['contact_email']} to proceed with the collection process.\n\nThank you for using our Lost & Found service.";

    $found_subject = "Owner Identified";
    $found_message = "Dear User,\n\nThe rightful owner of the item \"{$item2['item_name']}\" reported at {$item2['location']} has been successfully identified.\n\nPlease contact the owner at {$item1['contact_email']} to arrange the return of the item.\n\nThank you for your cooperation and support.";

}else{

    // item1 = FOUND
    $lost_id = $item2['id'];
    $found_id = $item1['id'];

    $lost_email = $item2['contact_email'];
    $found_email = $item1['contact_email'];

    $lost_subject = "Your Reported Item Has Been Found";
    $lost_message = "Dear User,\n\nWe are pleased to inform you that your reported item, \"{$item2['item_name']}\" has been found at {$item1['location']}.\n\nYou may contact the finder at {$item1['contact_email']} to proceed with the collection process.\n\nThank you for using our Lost & Found service.";

    $found_subject = "Owner Identified";
    $found_message = "Dear User,\n\nThe rightful owner of the item \"{$item1['item_name']}\" reported at {$item1['location']} has been successfully identified.\n\nPlease contact the owner at {$item2['contact_email']} to arrange the return of the item.\n\nThank you for your cooperation and support.";
}

/* ===============================
   RETURN JSON (WITH IDS)
================================= */

echo json_encode([
    "lost_email" => $lost_email,
    "lost_subject" => $lost_subject,
    "lost_message" => $lost_message,
    "found_email" => $found_email,
    "found_subject" => $found_subject,
    "found_message" => $found_message,
    "lost_id" => $lost_id,
    "found_id" => $found_id
]);

exit;
?>