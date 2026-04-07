<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: home.php");
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

$total_reports = $conn->query("SELECT COUNT(*) as total FROM items")->fetch_assoc()['total'];
$resolved_cases = $conn->query("SELECT COUNT(*) as total FROM items WHERE resolution_status='resolved'")->fetch_assoc()['total'];
$pending_reports = $conn->query("SELECT COUNT(*) as total FROM items WHERE verification_status='pending'")->fetch_assoc()['total'];

/* SEND BOTH EMAILS */
if(isset($_POST['send_mail'])){
    $lost_id = $_POST['lost_id'];
    $found_id = $_POST['found_id'];

    if(!empty($lost_id)){
        $conn->query("UPDATE items SET resolution_status='resolved' WHERE id=$lost_id");
    }

    if(!empty($found_id)){
        $conn->query("UPDATE items SET resolution_status='resolved' WHERE id=$found_id");
    }

    $lost_email = $_POST['lost_email'];
    $lost_subject = $_POST['lost_subject'];
    $lost_message = $_POST['lost_message'];

    $found_email = $_POST['found_email'];
    $found_subject = $_POST['found_subject'];
    $found_message = $_POST['found_message'];

    $headers = "From: admin@yourcollege.com\r\n";

    if(!empty($lost_email)){
        mail($lost_email, $lost_subject, $lost_message, $headers);
    }

    if(!empty($found_email)){
        mail($found_email, $found_subject, $found_message, $headers);
    }

    echo "<script>alert('Emails Sent Successfully');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}
body{background:#0f172a;color:white;}
.topbar{display:flex;justify-content:flex-end;padding:15px 30px;background:#111c33;}
.wrapper{display:flex;}
.sidebar{width:220px;background:#111c33;min-height:100vh;padding:20px;}
.sidebar h3{margin-bottom:20px;color:#3b82f6;}
.sidebar a{display:block;padding:10px;margin-bottom:10px;color:white;text-decoration:none;border-radius:6px;}
.sidebar a:hover{background:#1e293b;}
.active{background:#1e293b;}
.main{flex:1;padding:30px;}
.dashboard{display:flex;gap:20px;margin-bottom:30px;}
.box{flex:1;background:#1e293b;padding:25px;border-radius:12px;text-align:center;}
.box h1{margin-top:10px;color:#3b82f6;}
table{width:100%;border-collapse:collapse;margin-top:20px;background:#1e293b;}
th{background:#2563eb;padding:12px;}
td{padding:10px;border-bottom:1px solid #334155;text-align:center;}
tr:hover{background:#334155;}
.button{padding:6px 12px;border-radius:5px;text-decoration:none;color:white;}
.verify{background:green;}
.delete{background:red;}
.mailBtn{
background:#3b82f6;
padding:6px 10px;
border-radius:5px;
color:white;
cursor:pointer;
border:none;
position:relative;
z-index:10;
}
.home{background:#3b82f6;padding:8px 15px;border-radius:5px;text-decoration:none;color:white;}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);z-index:999;}
.modal-content{background:#1e293b;margin:5% auto;padding:20px;width:700px;border-radius:10px;position:relative;}
.close{position:absolute;right:15px;top:10px;font-size:22px;cursor:pointer;}
input{
    width:100%;
    padding:8px;
    margin-bottom:10px;
    border:none;
    border-radius:5px;
}
textarea{
    width:100%;
    height:145px;
    padding:10px;
    margin-bottom:15px;
    border:none;
    border-radius:5px;
    resize:none;
}
button{cursor:pointer;padding:8px 15px;border:none;border-radius:5px;background:#3b82f6;color:white;}
</style>
</head>
<body>

<div class="topbar">
<a href="home.php" class="home">🏠 Home</a>
<a href="logout.php" class="home" style="background:#ef4444;">Logout</a>
</div>

<div class="wrapper">
<div class="sidebar">
<h3>Admin Panel</h3>
<a href="?page=dashboard" class="<?= $page=='dashboard'?'active':'' ?>">Dashboard</a>
<a href="?page=manage" class="<?= $page=='manage'?'active':'' ?>">Manage Reports</a>
<a href="?page=resolved" class="<?= $page=='resolved'?'active':'' ?>">Resolved Reports</a>
</div>

<div class="main">

<?php if($page == 'dashboard'){ ?>
<h2>Dashboard</h2>
<div class="dashboard">
<div class="box"><h3>Total Reports</h3><h1><?= $total_reports ?></h1></div>
<div class="box"><h3>Resolved Cases</h3><h1><?= $resolved_cases ?></h1></div>
<div class="box"><h3>Pending Reports</h3><h1><?= $pending_reports ?></h1></div>
</div>

<h2>Verified Reports</h2>
<input type="text" id="verifiedSearch" placeholder="Search Verified Reports..." style="padding:8px;width:300px;border-radius:5px;margin-bottom:15px;">
<select id="verifiedFilter" style="padding:8px;border-radius:5px;margin-left:10px;">
<option value="">All</option>
<option value="lost">Lost</option>
<option value="found">Found</option>
</select>
<table id="verifiedTable">
<tr>
<th>User</th>
<th>Item</th>
<th>Status</th>
<th>Location</th>
<th>Contact Email</th>
<th>Mail</th>
</tr>
<?php
$verified = $conn->query("
SELECT items.*, users.username
FROM items
JOIN users ON items.user_id = users.id
WHERE items.verification_status='verified'
AND (items.resolution_status IS NULL OR items.resolution_status='open') ORDER BY items.id DESC
");

while($row = $verified->fetch_assoc()){
?>
<tr>
<td><?= $row['username'] ?></td>
<td><?= $row['item_name'] ?></td>
<td><?= $row['status'] ?></td>
<td><?= $row['location'] ?></td>
<td><?= $row['contact_email'] ?></td>
<td>
<button class="mailBtn" onclick="setEmailAndOpenMatch('<?= $row['id'] ?>','<?= $row['item_name'] ?>','<?= strtolower($row['status']) ?>','<?= $row['location'] ?>','<?= $row['contact_email'] ?>')">✉</button>
</td>
</tr>
<?php } ?>
</table>
<?php } ?>

<?php if($page == 'manage'){ ?>
<h2>Manage Reports</h2>
<input type="text" id="manageSearch" placeholder="Search Manage Reports..." style="padding:8px;width:300px;border-radius:5px;margin-bottom:15px;">
<table id="manageTable">
<tr>
<th>User</th>
<th>Item</th>
<th>Status</th>
<th>Action</th>
</tr>
<?php
$pending = $conn->query("
SELECT items.*, users.username
FROM items
JOIN users ON items.user_id = users.id
WHERE items.verification_status='pending'
ORDER BY items.id DESC
");
while($row = $pending->fetch_assoc()){
echo "<tr>
<td>{$row['username']}</td>
<td>{$row['item_name']}</td>
<td>{$row['status']}</td>
<td>
<a class='button verify' href='verify.php?id={$row['id']}'>Verify</a>
<a class='button delete' href='delete.php?id={$row['id']}'>Delete</a>
</td>
</tr>";
}
?>
</table>
<?php } ?>

<?php if($page == 'resolved'){ ?>
<h2>Resolved Reports</h2>
<table>
<tr>
<th>User</th>
<th>Item</th>
<th>Status</th>
<th>Location</th>
</tr>
<?php
$resolved = $conn->query("
SELECT items.*, users.username
FROM items
JOIN users ON items.user_id = users.id
WHERE items.resolution_status='resolved'
ORDER BY items.id DESC
");
while($row = $resolved->fetch_assoc()){
echo "<tr>
<td>{$row['username']}</td>
<td>{$row['item_name']}</td>
<td>{$row['status']}</td>
<td>{$row['location']}</td>
</tr>";
}
?>
</table>
<?php } ?>

</div>
</div>

<!-- Match & Mail Modals -->
<div id="matchPopup" class="modal">
<div class="modal-content">
<span class="close" onclick="closeMatchPopup()">&times;</span>
<h3>Match Reports</h3>
<div id="matchingReportsBox">Checking matches...</div>
<br>
<button onclick="sendMatchEmail()">MATCH</button>
<button onclick="openManualMail()">Send Manual</button>
</div>
</div>

<div id="noMatchPopup" class="modal">
<div class="modal-content" style="width:400px;text-align:center;">
<span class="close" onclick="closeNoMatchPopup()">&times;</span>
<h3 id="noMatchMessage"></h3>
<br>
<button onclick="closeNoMatchPopup()">OK</button>
</div>
</div>

<div id="mailModal" class="modal">
<div class="modal-content">
<span class="close" onclick="closeMailModal()">&times;</span>
<h3>Send Email</h3>
<form method="POST">
<input type="hidden" name="lost_id" id="lost_id">
<input type="hidden" name="found_id" id="found_id">

<div class="section-title">For Lost User</div>
<input type="email" name="lost_email" id="lost_email" readonly>
<input type="text" name="lost_subject" id="lost_subject">
<textarea name="lost_message" id="lost_message"></textarea>

<div class="section-title">For Found User</div>
<input type="email" name="found_email" id="found_email" readonly>
<input type="text" name="found_subject" id="found_subject">
<textarea name="found_message" id="found_message"></textarea>

<button type="submit" name="send_mail">Send</button>
</form>
</div>
</div>

<script>
let selectedId, selectedName, selectedStatus, selectedLocation, selectedEmail;

function setEmailAndOpenMatch(id,name,status,location,email){
selectedId=id; selectedName=name; selectedStatus=status; selectedLocation=location; selectedEmail=email;

fetch("get_matches.php?id="+id+"&name="+name+"&status="+status)
.then(res=>res.text())
.then(data=>{
    if(data.trim()==="NO_MATCH"){
        let message = (status === "lost")
            ? "No matching items found yet. We’ll keep looking for you!"
            : "No matching reports found yet. Thank you for helping us keep things connected!";
        document.getElementById("noMatchMessage").innerText = message;
        document.getElementById("noMatchPopup").style.display = "block";
        return;
    }
    document.getElementById("matchingReportsBox").innerHTML=data;
    document.getElementById("matchPopup").style.display="block";
});
}

function sendMatchEmail(){
let selectedMatch=document.querySelector('input[name="match_item"]:checked');
if(!selectedMatch){ alert("Select match"); return; }

fetch("auto_match_mail.php?id="+selectedId+"&match_id="+selectedMatch.value)
.then(res=>res.json())
.then(data=>{
document.getElementById("lost_email").value=data.lost_email;
document.getElementById("lost_subject").value=data.lost_subject;
document.getElementById("lost_message").value=data.lost_message;
document.getElementById("found_email").value=data.found_email;
document.getElementById("found_subject").value=data.found_subject;
document.getElementById("found_message").value=data.found_message;
document.getElementById("lost_id").value = data.lost_id;
document.getElementById("found_id").value = data.found_id;
closeMatchPopup();
document.getElementById("mailModal").style.display="block";
})
.catch(e=>{
console.log("JSON ERROR:", e); alert("Server error. Check console.");
});
}

function openManualMail(){
if(selectedStatus==="lost"){ document.getElementById("lost_email").value=selectedEmail; }
else{ document.getElementById("found_email").value=selectedEmail; }
document.getElementById("mailModal").style.display="block";
}

function closeMatchPopup(){document.getElementById("matchPopup").style.display="none";}
function closeMailModal(){document.getElementById("mailModal").style.display="none";}
function closeNoMatchPopup(){document.getElementById("noMatchPopup").style.display="none";}

// VERIFIED SEARCH
let verifiedSearch = document.getElementById("verifiedSearch");
if(verifiedSearch){
verifiedSearch.addEventListener("keyup", function(){
let value = this.value.toLowerCase();
let rows = document.querySelectorAll("#verifiedTable tr");
rows.forEach((row,index)=>{ if(index===0) return; row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none"; });
});
}

// MANAGE SEARCH
let manageSearch = document.getElementById("manageSearch");
if(manageSearch){
manageSearch.addEventListener("keyup", function(){
let value = this.value.toLowerCase();
let rows = document.querySelectorAll("#manageTable tr");
rows.forEach((row,index)=>{ if(index===0) return; row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none"; });
});
}

// VERIFIED FILTER
let verifiedFilter = document.getElementById("verifiedFilter");
if(verifiedFilter){
verifiedFilter.addEventListener("change", function(){
let value=this.value.toLowerCase();
let rows=document.querySelectorAll("#verifiedTable tr");
rows.forEach((row,index)=>{
if(index===0) return;
let statusCell=row.cells[2];
if(!statusCell) return;
let status=statusCell.innerText.toLowerCase();
row.style.display=(value===""||status===value) ? "" : "none";
});
});
}
</script>

</body>
</html>