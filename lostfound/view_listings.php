<?php
session_start();
include 'db.php';

// Only logged-in users
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}

// Get the logged-in user ID
$user_id = $_SESSION['user']['id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Listings</title>
    <style>
body{
    margin:0;
    padding:40px;
    background:#0f172a;
    font-family:Arial, sans-serif;
    color:white;
}

h2{
    text-align:center;
    color:#3b82f6;
    margin-bottom:30px;
}

.table-container{
    background:#111827;
    padding:20px;
    border-radius:15px;
    box-shadow:0 0 30px #2563eb;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:linear-gradient(to right,#2563eb,#3b82f6);
    padding:12px;
    text-align:left;
    font-size:14px;
}

td{
    padding:12px;
    border-bottom:1px solid #334155;
    font-size:14px;
}

tr:hover{
    background:#1e293b;
}

.status-lost{
    background:#dc2626;
    padding:5px 10px;
    border-radius:6px;
    font-size:12px;
}

.status-found{
    background:#16a34a;
    padding:5px 10px;
    border-radius:6px;
    font-size:12px;
}

.edit-btn{
    background:#f59e0b;
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
    color:white;
    font-size:12px;
}

.edit-btn:hover{
    opacity:0.8;
}

.back{
    display:inline-block;
    margin-top:20px;
    padding:10px 18px;
    background:linear-gradient(to right,#2563eb,#3b82f6);
    color:white;
    text-decoration:none;
    border-radius:8px;
}

.back:hover{
    opacity:0.9;
}

.no-data{
    text-align:center;
    margin-top:20px;
    color:#94a3b8;
}
</style>
</head>
<body>

<h2>My Reports</h2>

<div class="table-container">

<?php
$query = "SELECT id, item_name, description, location, contact_email, status 
          FROM items 
          WHERE user_id='$user_id' 
          ORDER BY id DESC";
$result = $conn->query($query);

if($result && $result->num_rows > 0){

    echo "<table>
    <tr>
        <th>Item Name</th>
        <th>Description</th>
        <th>Location</th>
        <th>Contact Info</th>
        <th>Status</th>
        <th>Action</th>
    </tr>";

    while($row = $result->fetch_assoc()){

        $statusClass = ($row['status'] == 'lost') ? "status-lost" : "status-found";

        echo "<tr>
            <td>{$row['item_name']}</td>
            <td>{$row['description']}</td>
            <td>{$row['location']}</td>
            <td>{$row['contact_email']}</td>
            <td><span class='$statusClass'>{$row['status']}</span></td>
            <td>
                <a class='edit-btn' href='edit_report.php?id={$row['id']}'>Edit</a>
            </td>
        </tr>";
    }

    echo "</table>";

}else{
    echo "<p class='no-data'>No items reported yet.</p>";
}
?>

</div>

<a class="back" href="home.php">Back to Home</a>
</body>
</html>


