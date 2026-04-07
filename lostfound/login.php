<?php
session_start();
include 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, username, email, password, role FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user && password_verify($password, $user['password'])){

        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        header("Location: home.php");
        exit;

    } else {
        $error = "Invalid Login Credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        body{
            margin:0;
            padding:0;
            background:#0f172a;
            font-family:Arial, sans-serif;
        }

        .login-box{
            width:350px;
            margin:100px auto;
            padding:30px;
            background:rgba(15,23,42,0.95);
            border-radius:15px;
            box-shadow:0 0 25px #2563eb;
            color:white;
        }

        h2{
            text-align:center;
            color:#3b82f6;
            margin-bottom:25px;
        }

        .input-box{
            position:relative;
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

        .toggle-password{
            position:absolute;
            right:15px;
            top:22px;
            cursor:pointer;
            color:#94a3b8;
            font-size:14px;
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

        .signup-link{
            text-align:center;
            margin-top:15px;
            font-size:14px;
        }

        .signup-link a{
            color:#3b82f6;
            text-decoration:none;
        }

        .signup-link a:hover{
            text-decoration:underline;
        }

        .error{
            color:#ff4d4d;
            text-align:center;
        }
    </style>
</head>

<body>

<div class="login-box">
    <h2>Login</h2>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">

        <input type="email" name="email" placeholder="Email" required>

        <div class="input-box">
            <input type="password" name="password" id="password" placeholder="Password" required>
            <span class="toggle-password" onclick="togglePassword()">👁</span>
        </div>

        <button type="submit">Login</button>

    </form>

    <div class="signup-link">
        Don't have an account? <a href="register.php">Signup here</a>
    </div>
</div>

<script>
function togglePassword(){
    var pass = document.getElementById("password");
    if(pass.type === "password"){
        pass.type = "text";
    } else {
        pass.type = "password";
    }
}
</script>

</body>
</html>