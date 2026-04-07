<?php session_start(); ?>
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
    background:#111827;
    border-radius:15px;
    box-shadow:0 0 30px #2563eb;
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
}

button:hover{
    opacity:0.9;
}

.signup-link{
    text-align:center;
    margin-top:15px;
}

.signup-link a{
    color:#3b82f6;
    text-decoration:none;
}

.signup-link a:hover{
    text-decoration:underline;
}
</style>

</head>

<body>

<div class="login-box">
    <h2>Login</h2>

    <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>
    </form>

    <div class="signup-link">
        New User? <a href="register.php">Register Here</a>
    </div>
</div>

</body>
</html>