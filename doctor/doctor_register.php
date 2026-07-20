<?php
require_once "../includes/config.php";
require_once "../includes/functions.php";

$success = false;
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $pass   = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Generate doctor HealthID
    $health_id = generateHealthID("DOCTOR", $mobile);

    // Check duplicate email
    $check = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $error = "Email already exists!";
    } else {
        // Insert doctor
        $stmt = $pdo->prepare("
            INSERT INTO users (health_id, name, email, mobile, password, role) 
            VALUES (?, ?, ?, ?, ?, 'doctor')
        ");
        $stmt->execute([$health_id, $name, $email, $mobile, $pass]);

        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Doctor Registration | Virtual Health ID</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{

    background:url("https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1600&q=80") no-repeat center center fixed;

    background-size:cover;

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    position:relative;

}

/* Dark Overlay */

body::before{

    content:"";

    position:absolute;

    inset:0;

    background:rgba(0,0,0,.55);

}

/* Card */

.container{

    position:relative;

    z-index:1;

    width:430px;

    background:rgba(255,255,255,.96);

    padding:40px;

    border-radius:18px;

    box-shadow:0 15px 35px rgba(0,0,0,.35);

    text-align:center;

}

/* Logo */

.logo{

    font-size:60px;

    margin-bottom:10px;

}

h2{

    color:#0077b6;

    margin-bottom:10px;

}

.subtitle{

    color:#666;

    margin-bottom:25px;

}

/* Inputs */

.input-group{

    text-align:left;

    margin-bottom:18px;

}

.input-group label{

    display:block;

    margin-bottom:6px;

    font-weight:600;

    color:#333;

}

.input-group input{

    width:100%;

    padding:13px;

    border:1px solid #ccc;

    border-radius:8px;

    font-size:15px;

    transition:.3s;

}

.input-group input:focus{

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

/* Success */

.success-box{

    background:#e8f8ed;

    border:2px solid #28a745;

    border-radius:12px;

    padding:25px;

}

.success-box h2{

    color:#28a745;

}

.home-btn{

    display:inline-block;

    margin-top:20px;

    padding:12px 25px;

    background:#28a745;

    color:white;

    text-decoration:none;

    border-radius:8px;

    transition:.3s;

}

.home-btn:hover{

    background:#1f7f35;

}

/* Error */

.error-box{

    background:#ffe8e8;

    color:#b00020;

    border:1px solid #dc3545;

    border-radius:8px;

    padding:12px;

    margin-bottom:20px;

}

/* Back */

.back{

    display:block;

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

<div class="container">

<?php if ($success): ?>

<div class="success-box">

<div class="logo">🎉</div>

<h2>Successfully Registered!</h2>

<p>Your Doctor account has been created successfully.</p>

<a href="../index.php" class="home-btn">
🏠 Back to Home
</a>

</div>

<?php else: ?>

<div class="logo">🩺</div>

<h2>Doctor Registration</h2>

<p class="subtitle">
Virtual Health ID Management System
</p>

<?php if ($error): ?>

<div class="error-box">
<?= $error ?>
</div>

<?php endif; ?>

<form method="POST">

<div class="input-group">
<label>Full Name</label>
<input type="text" name="name" required>
</div>

<div class="input-group">
<label>Email Address</label>
<input type="email" name="email" required>
</div>

<div class="input-group">
<label>Password</label>
<input type="password" name="password" required>
</div>

<div class="input-group">
<label>Mobile Number</label>
<input type="text" name="mobile" required>
</div>

<button type="submit">
Register
</button>

</form>

<a href="../index.php" class="back">
← Back to Home
</a>

<?php endif; ?>

</div>

</body>
</html>