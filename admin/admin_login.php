<?php
session_start();

// HARD-CODED ADMIN CREDENTIALS
$ADMIN_EMAIL = "karthik6@gmail.com";
$ADMIN_PASSWORD = "karthik@123";

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $pass  = trim($_POST["password"]);

    // Validate admin credentials
    if ($email === $ADMIN_EMAIL && $pass === $ADMIN_PASSWORD) {

        // Start admin session
        $_SESSION['user_id'] = 1; 
        $_SESSION['role'] = 'admin';

        // Redirect to admin dashboard
        header("Location: admin_dashboard.php");
        exit();
    } 
    else {
        $error = "Invalid admin credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | Virtual Health ID</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    height:100vh;

    background:url("https://images.unsplash.com/photo-1586773860418-d37222d8fce3?auto=format&fit=crop&w=1600&q=80")
    no-repeat center center fixed;

    background-size:cover;

    display:flex;
    justify-content:center;
    align-items:center;
    position:relative;
}

body::before{
    content:"";
    position:absolute;
    inset:0;
    background:rgba(0,0,0,.55);
}

.login-box{

    position:relative;
    z-index:2;

    width:400px;

    background:rgba(255,255,255,.95);

    padding:40px;

    border-radius:18px;

    box-shadow:0 15px 35px rgba(0,0,0,.35);

    text-align:center;

}

.icon{
    font-size:60px;
    margin-bottom:10px;
}

h2{
    color:#0077b6;
    margin-bottom:10px;
}

.subtitle{
    color:#666;
    margin-bottom:30px;
}

.error{
    background:#ffe5e5;
    color:#c62828;
    padding:10px;
    border-radius:6px;
    margin-bottom:20px;
}

.input-group{
    text-align:left;
    margin-bottom:18px;
}

.input-group label{
    display:block;
    margin-bottom:6px;
    color:#333;
    font-weight:600;
}

.input-group input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
    transition:.3s;
}

.input-group input:focus{
    outline:none;
    border-color:#0077b6;
    box-shadow:0 0 8px rgba(0,119,182,.25);
}

button{
    width:100%;
    padding:13px;
    background:#0077b6;
    color:white;
    border:none;
    border-radius:8px;
    font-size:17px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#023e8a;
}

.back{
    display:inline-block;
    margin-top:20px;
    color:#0077b6;
    text-decoration:none;
    font-weight:bold;
}

.back:hover{
    text-decoration:underline;
}

</style>
</head>

<body>

<div class="login-box">

<div class="icon">🛡️</div>

<h2>Admin Login</h2>

<p class="subtitle">
Virtual Health ID Management System
</p>

<?php
if (isset($error)) {
    echo "<div class='error'>$error</div>";
}
?>

<form method="POST">

<div class="input-group">
<label>Email Address</label>
<input type="email" name="email" required>
</div>

<div class="input-group">
<label>Password</label>
<input type="password" name="password" required>
</div>

<button type="submit">Login</button>

</form>

<a href="../index.php" class="back">← Back to Home</a>

</div>

</body>
</html>