<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$id = $_GET['id'];

/* GET CURRENT DATA */
$query = $conn->query("SELECT * FROM items WHERE id='$id' AND user_id='$user_id'");
$item = $query->fetch_assoc();

/* UPDATE DATA */
if(isset($_POST['update'])){

    $item_name = $_POST['item_name'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $contact_email = $_POST['contact_email'];

    $sql = "UPDATE items 
            SET item_name='$item_name',
                description='$description',
                location='$location',
                contact_email='$contact_email'
            WHERE id='$id'";

    if($conn->query($sql)){

        echo "<script>
        alert('Report updated successfully');
        window.location='view_listings.php';
        </script>";

        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Report</title>

<style>

body{
background:#0f172a;
font-family:Arial;
color:white;
padding:40px;
}

.container{
background:#111827;
padding:30px;
border-radius:10px;
width:400px;
margin:auto;
}

h2{
text-align:center;
color:#3b82f6;
}

input,textarea{
width:100%;
padding:10px;
margin:10px 0;
border:none;
border-radius:6px;
}

button{
background:#2563eb;
color:white;
padding:10px;
border:none;
border-radius:6px;
cursor:pointer;
width:100%;
}

button:hover{
opacity:0.9;
}

</style>

</head>

<body>

<div class="container">

<h2>Edit Report</h2>

<form method="post">

<label>Item Name</label>
<input type="text" name="item_name" value="<?php echo $item['item_name']; ?>" required>

<label>Description</label>
<textarea name="description" required><?php echo $item['description']; ?></textarea>

<label>Location</label>
<input type="text" name="location" value="<?php echo $item['location']; ?>" required>

<label>Contact Email</label>
<input type="email" name="contact_email" value="<?php echo $item['contact_email']; ?>" required>

<button type="submit" name="update">Update Report</button>

</form>

</div>

</body>
</html>