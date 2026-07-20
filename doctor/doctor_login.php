<?php
session_start();
require_once "../includes/config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $pass  = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? AND role='doctor'");
    $stmt->execute([$email]);
    $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($doctor && password_verify($pass, $doctor['password'])) {
        
        $_SESSION['user_id'] = $doctor['id'];
        $_SESSION['role'] = 'doctor';
        $_SESSION['username'] = $doctor['name'];

        header("Location: doctor_dashboard.php");
        exit;
    } else {
        $error = "Invalid doctor credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Doctor Login | Virtual Health ID</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{

    background:url("https://images.unsplash.com/photo-1584982751601-97dcc096659c?auto=format&fit=crop&w=1600&q=80") no-repeat center center fixed;

    background-size:cover;

    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;

    position:relative;
}

/* Dark Overlay */

body::before{

    content:"";

    position:absolute;
    inset:0;

    background:rgba(0,0,0,.55);

}

/* Login Card */

.login-box{

    position:relative;
    z-index:1;

    width:420px;

    background:rgba(255,255,255,.96);

    padding:40px;

    border-radius:18px;

    box-shadow:0 15px 35px rgba(0,0,0,.35);

}

.logo{

    text-align:center;
    font-size:60px;
    margin-bottom:10px;

}

h2{

    text-align:center;
    color:#0077b6;
    margin-bottom:8px;

}

.subtitle{

    text-align:center;
    color:#666;
    margin-bottom:30px;

}

/* Error */

.error{

    background:#ffe5e5;

    color:#b00020;

    padding:12px;

    border-radius:8px;

    margin-bottom:20px;

    text-align:center;

}

/* Inputs */

.form-group{

    margin-bottom:20px;

}

label{

    display:block;

    margin-bottom:6px;

    font-weight:600;

    color:#333;

}

input{

    width:100%;

    padding:13px;

    border:1px solid #ccc;

    border-radius:8px;

    font-size:15px;

    transition:.3s;

}

input:focus{

    outline:none;

    border-color:#0077b6;

    box-shadow:0 0 8px rgba(0,119,182,.3);

}

/* Button */

button{

    width:100%;

    padding:14px;

    border:none;

    border-radius:8px;

    background:#0077b6;

    color:white;

    font-size:17px;

    cursor:pointer;

    transition:.3s;

}

button:hover{

    background:#023e8a;

}

/* Back */

.back{

    display:block;

    text-align:center;

    margin-top:20px;

    text-decoration:none;

    color:#0077b6;

    font-weight:bold;

}

.back:hover{

    text-decoration:underline;

}

</style>

</head>

<body>

<div class="login-box">

<div class="logo">🩺</div>

<h2>Doctor Login</h2>

<p class="subtitle">
Virtual Health ID Management System
</p>

<?php if (!empty($error)) { ?>
<div class="error">
<?= $error ?>
</div>
<?php } ?>

<form method="POST">

<div class="form-group">

<label>Email Address</label>

<input
type="email"
name="email"
required>

</div>

<div class="form-group">

<label>Password</label>

<input
type="password"
name="password"
required>

</div>

<button type="submit">
Login
</button>

</form>

<a href="../index.php" class="back">
← Back to Home
</a>

</div>

</body>
</html>