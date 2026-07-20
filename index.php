<?php
require_once 'includes/config.php';
?>
<!doctype html>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Virtual Health ID System</title>

<link rel="stylesheet" href="css/style.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI, sans-serif;
}

body{

    /* Hospital Background Image */
    background:url("https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80") no-repeat center center fixed;

    background-size:cover;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* Dark Overlay */

body::before{
    content:"";
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.45);
}

.container{

    position:relative;
    z-index:1;

    width:430px;
    padding:40px;

    background:rgba(255,255,255,0.92);

    border-radius:20px;

    text-align:center;

    box-shadow:0 15px 35px rgba(0,0,0,.4);

    backdrop-filter:blur(6px);
}

.logo{

    font-size:60px;
    margin-bottom:10px;

}

h1{

    color:#0077b6;
    margin-bottom:10px;

}

p{

    color:#555;
    margin-bottom:25px;

}

.section-title{

    margin:20px 0 15px;
    color:#333;

}

.btn{

    display:block;

    width:100%;

    text-decoration:none;

    color:white;

    padding:14px;

    margin:10px 0;

    border-radius:8px;

    font-size:17px;

    transition:.3s;

    font-weight:bold;

}

.user{
    background:#0077b6;
}

.doctor{
    background:#16a34a;
}

.admin{
    background:#e67e22;
}

.btn:hover{

    transform:translateY(-3px);

    box-shadow:0 8px 18px rgba(0,0,0,.3);

}

.footer{

    margin-top:20px;

    color:#777;

    font-size:13px;

}

</style>

</head>

<body>

<div class="container">

<div class="logo">🏥</div>

<h1>Virtual Health ID System</h1>

<p>Secure Digital Health Records for Patients & Doctors</p>

<h3 class="section-title">Login As</h3>

<a href="user/user_login.php" class="btn user">👤 User Login</a>

<a href="doctor/doctor_login.php" class="btn doctor">🩺 Doctor Login</a>

<a href="admin/admin_login.php" class="btn admin">🛡 Admin Login</a>

<h3 class="section-title">Register As</h3>

<a href="user/user_register.php" class="btn user">📝 User Registration</a>

<a href="doctor/doctor_register.php" class="btn doctor">📝 Doctor Registration</a>

<div class="footer">
© 2026 Virtual Health ID System
</div>

</div>

</body>
</html>