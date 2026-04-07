<?php
include 'db.php';

$id = intval($_GET['id']);
$name = strtolower(trim($_GET['name']));
$status = strtolower(trim($_GET['status']));

$match_status = ($status == 'lost') ? 'found' : 'lost';

/* Match using LOWER() for case-insensitive comparison */
$sql = "SELECT items.*, users.username, users.email 
        FROM items 
        JOIN users ON items.user_id = users.id
        WHERE LOWER(items.item_name) = ?
        AND LOWER(items.status) = ?
        AND items.verification_status = 'verified'
        AND items.id != ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $name, $match_status, $id);
$stmt->execute();
$result = $stmt->get_result();

/* If no match */
if($result->num_rows == 0){
    echo "NO_MATCH";
    exit;
}

/* If matches found */
echo "<table border='1' width='100%' cellpadding='5'>";
echo "<tr>
<th>Select</th>
<th>User</th>
<th>Item</th>
<th>Description</th>
<th>Location</th>
<th>Contact Email</th>
</tr>";

$single = ($result->num_rows == 1) ? true : false;

while($row = $result->fetch_assoc()){

    $checked = $single ? "checked" : "";

    echo "<tr>
    <td>
        <input type='radio' 
        name='match_item' 
        value='{$row['id']}'
        $checked>
    </td>
    <td>{$row['username']}</td>
    <td>{$row['item_name']}</td>
    <td>{$row['description']}</td>
    <td>{$row['location']}</td>
    <td>{$row['contact_email']}</td>
    </tr>";
}

echo "</table>";
?>