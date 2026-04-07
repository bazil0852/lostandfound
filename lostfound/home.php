<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}

$role = $_SESSION['user']['role'];
$username = $_SESSION['user']['username'];
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>-Lost and Found Home</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background: url('bgk.jpeg') no-repeat center center/cover; /* UPDATED TO LOCAL IMAGE */
    color:white;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    background:rgba(0,0,0,0.6);
}

.navbar h2{
    margin:0;
}

.nav-links a{
    text-decoration:none;
    color:white;
    margin-left:20px;
    padding:8px 15px;
    border-radius:5px;
    background:#1e90ff;
}

.nav-links a.admin{
    background:#28a745;
}

.nav-links a.logout{
    background:red;
}

/* HERO SECTION */
.hero{
    text-align:center;
    padding:120px 20px;
    background:rgba(0,0,0,0.6);
}

.hero h1{
    font-size:40px;
}

.hero p{
    font-size:18px;
    margin-bottom:30px;
}

.hero a{
    text-decoration:none;
    background:#1e90ff;
    padding:15px 30px;
    border-radius:8px;
    color:white;
    font-size:18px;
}

/* FEATURES */
.features{
    display:flex;
    justify-content:center;
    gap:30px;
    padding:50px 20px;
    background:rgba(0,0,0,0.7);
}

.card{
    background:rgba(255,255,255,0.1);
    padding:25px;
    border-radius:10px;
    width:250px;
    text-align:center;
}

.card h3{
    margin-top:10px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2> </h2>
    <div class="nav-links">
        <a href="report.php">Report Item</a>
        <a href="view_listings.php">View Listings</a>

        <?php if($role == 'admin'){ ?>
            <a class="admin" href="admin.php">Admin Panel</a>
        <?php } ?>

        <a class="logout" href="logout.php">Logout</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Lost & Found Management System</h1>
    <p>Easily report and retrieve lost items with our system.</p>
    <a href="report.php">Report Item</a>
</div>

<!-- FEATURES -->
<div class="features">
    <div class="card">
        <h3>📋 Easy Reporting</h3>
        <p>Quickly submit lost and found reports.</p>
    </div>

    <div class="card">
        <h3>✅ Verified Listings</h3>
        <p>Ensuring accurate and valid reports.</p>
    </div>

    <div class="card">
        <h3>🔐 Secure System</h3>
        <p>Your data is safe and protected.</p>
    </div>
</div>

</body>
</html>

