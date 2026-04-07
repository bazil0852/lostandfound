<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$errors = [];
$success = "";

// Set timezone (important for future)
date_default_timezone_set("Asia/Kolkata");

if(isset($_POST['submit'])){

    $item_name = trim($_POST['item_name']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location']);
    $status = $_POST['status'];
    $contact_email = trim($_POST['contact_email']);

    // ------------------- SERVER VALIDATION -------------------
    if(strlen($item_name) < 3 || strlen($item_name) > 20){
        $errors[] = "Item name must be 3-20 characters";
    }

    if(strlen($description) < 5 || strlen($description) > 50){
        $errors[] = "Description must be 5-50 characters";
    }

    if(strlen($location) < 4 || strlen($location) > 20){
        $errors[] = "Location must be 4-20 characters";
    }

    if(!filter_var($contact_email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "Contact email is not valid";
    }

    if(empty($status) || !in_array($status, ['lost','found'])){
        $errors[] = "Status must be Lost or Found";
    }

    if(empty($errors)){
        $stmt = $conn->prepare("INSERT INTO items (user_id, item_name, description, location, status, contact_email, verification_status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("isssss", $user_id, $item_name, $description, $location, $status, $contact_email);

        if($stmt->execute()){
            $success = "Item reported successfully!";
        } else {
            $errors[] = "Database error: ".$stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Report Item</title>
<style>
body{
    margin:0;
    padding:0;
    background:#0f172a;
    font-family:Arial, sans-serif;
    color:white;
}

.container{
    width:420px;
    margin:60px auto;
    padding:30px;
    background:#111827;
    border-radius:15px;
    box-shadow:0 0 30px #2563eb;
}

h2{
    text-align:center;
    color:#3b82f6;
    margin-bottom:20px;
}

label{
    font-size:14px;
}

input, select, textarea{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #334155;
    background:#1e293b;
    color:white;
    box-sizing:border-box;
}

textarea{
    resize:none;
    height:80px;
}

input:focus, select:focus, textarea:focus{
    outline:none;
    border:1px solid #3b82f6;
    box-shadow:0 0 10px #3b82f6;
}

input[type=submit]{
    background:linear-gradient(to right,#2563eb,#3b82f6);
    border:none;
    font-weight:bold;
    cursor:pointer;
}

input[type=submit]:hover{
    opacity:0.9;
}

.error{
    background:#7f1d1d;
    padding:10px;
    border-radius:8px;
    margin-bottom:10px;
}

.success{
    background:#14532d;
    padding:10px;
    border-radius:8px;
    margin-bottom:10px;
}

.back-link{
    text-align:center;
    margin-top:15px;
}

.back-link a{
    color:#3b82f6;
    text-decoration:none;
}

.back-link a:hover{
    text-decoration:underline;
}
</style>
<script>
function validateForm(){
    var item_name = document.getElementById("item_name").value.trim();
    var description = document.getElementById("description").value.trim();
    var location = document.getElementById("location").value.trim();
    var contact_email = document.getElementById("contact_email").value.trim();
    var status = document.getElementById("status").value;
    var errors = [];

    if(item_name.length < 3 || item_name.length > 20){
        errors.push("Item name must be 3-20 characters");
    }
    if(description.length < 5 || description.length > 50){
        errors.push("Description must be 5-50 characters");
    }
    if(location.length < 4 || location.length > 20){
        errors.push("Location must be 4-20 characters");
    }

    // Improved email regex
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!emailPattern.test(contact_email)){
        errors.push("Contact email is not valid");
    }

    if(status != 'lost' && status != 'found'){
        errors.push("Select Lost or Found");
    }

    if(errors.length > 0){
        alert(errors.join("\n"));
        return false;
    }
    return true;
}
</script>
</head>
<body>

<div class="container">

<h2>Report Item</h2>

<?php
if(!empty($errors)){
    echo "<div class='error'>".implode("<br>", $errors)."</div>";
}
if($success != ""){
    echo "<div class='success'>$success</div>";
}
?>

<form method="POST" onsubmit="return validateForm();">

    <label>Item Name</label>
    <input type="text" name="item_name" id="item_name"
           value="<?php echo isset($item_name)?htmlspecialchars($item_name):''; ?>" required>

    <label>Description</label>
    <textarea name="description" id="description" required><?php echo isset($description)?htmlspecialchars($description):''; ?></textarea>

    <label>Location</label>
    <input type="text" name="location" id="location"
           value="<?php echo isset($location)?htmlspecialchars($location):''; ?>" required>

    <label>Status</label>
    <select name="status" id="status" required>
        <option value="lost" <?php if(isset($status)&&$status=='lost') echo "selected"; ?>>Lost</option>
        <option value="found" <?php if(isset($status)&&$status=='found') echo "selected"; ?>>Found</option>
    </select>

    <label>Contact Email</label>
    <input type="email" name="contact_email" id="contact_email"
           value="<?php echo isset($contact_email)?htmlspecialchars($contact_email):''; ?>" required>

    <input type="submit" name="submit" value="Report Item">
</form>

<div class="back-link">
    <a href="home.php">Back to Home</a>
</div>

</div>

</body>
</html>

