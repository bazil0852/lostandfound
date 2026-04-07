<?php
include 'db.php';

$errors = [];
$success = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    /* ================= EMAIL VALIDATION ================= */

    // 1. Format check
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "Invalid email format.";
    } else {
        // 2. Deliverable domain check (MX record)
        $domain = substr(strrchr($email, "@"), 1);
        if(!checkdnsrr($domain, "MX")){
            $errors[] = "Email domain is not deliverable.";
        }
    }

    // 3. Check duplicate email
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s",$email);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        $errors[] = "Email already registered.";
    }
    $check->close();


    /* ================= PASSWORD VALIDATION ================= */

    if(strlen($password) < 8){
        $errors[] = "Password must be at least 8 characters.";
    }

    if(!preg_match('/[\W]/', $password)){
        $errors[] = "Password must contain at least 1 special character.";
    }

    if($password !== $confirm_password){
        $errors[] = "Passwords do not match.";
    }

    /* ================= INSERT USER ================= */

    if(empty($errors)){
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users(username,email,password) VALUES(?,?,?)");
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        if($stmt->execute()){
            $success = "Registered Successfully!";
        } else {
            $errors[] = "Database error.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>

    <style>
        body{
            margin:0;
            padding:0;
            background:#0f172a;
            font-family:Arial, sans-serif;
        }

        .container{
            width:350px;
            margin:80px auto;
            padding:30px;
            background:rgba(15,23,42,0.95);
            border-radius:15px;
            box-shadow:0 0 25px #1e3a8a;
            color:white;
        }

        h2{
            text-align:center;
            color:#3b82f6;
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:12px;
            margin:10px 0;
            border-radius:8px;
            border:1px solid #334155;
            background:#1e293b;
            color:white;
            font-size:14px;
        }

        input:focus{
            outline:none;
            border:1px solid #3b82f6;
            box-shadow:0 0 10px #3b82f6;
        }

        button{
            width:100%;
            padding:12px;
            margin-top:15px;
            border:none;
            border-radius:8px;
            background:linear-gradient(to right,#2563eb,#3b82f6);
            color:white;
            font-weight:bold;
            cursor:pointer;
            font-size:15px;
        }

        button:hover{
            opacity:0.9;
        }

        .error{
            background:#7f1d1d;
            padding:10px;
            border-radius:8px;
            margin-bottom:15px;
        }

        .success{
            background:#14532d;
            padding:10px;
            border-radius:8px;
            margin-bottom:15px;
            text-align:center;
        }

        .login-link{
            text-align:center;
            margin-top:15px;
            font-size:14px;
        }

        .login-link a{
            color:#3b82f6;
            text-decoration:none;
        }

        .login-link a:hover{
            text-decoration:underline;
        }
    </style>

<script>
function validateForm(){

    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;
    let confirm_password = document.getElementById("confirm_password").value;

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(!emailPattern.test(email)){
        alert("Invalid email format.");
        return false;
    }

    if(password.length < 8){
        alert("Password must be at least 8 characters.");
        return false;
    }

    if(!/[^\w]/.test(password)){
        alert("Password must contain at least 1 special character.");
        return false;
    }

    if(password !== confirm_password){
        alert("Passwords do not match.");
        return false;
    }

    return true;
}
</script>

</head>

<body>

<div class="container">
    <h2>Signup</h2>

    <?php
    if(!empty($errors)){
        echo "<div class='error'>";
        foreach($errors as $error){
            echo $error."<br>";
        }
        echo "</div>";
    }

    if($success != ""){
        echo "<div class='success'>$success</div>";
    }
    ?>

    <form method="POST" onsubmit="return validateForm();">
        <input type="text" name="username" placeholder="Username" required>

        <input type="email" name="email" id="email" placeholder="Email" required>

        <input type="password" name="password" id="password" placeholder="Password" required>

        <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>

        <button type="submit">Signup</button>
    </form>

    <div class="login-link">
        Already have an account? <a href="index.php">Login here</a>
    </div>
</div>

</body>
</html>