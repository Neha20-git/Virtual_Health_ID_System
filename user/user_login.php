<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $pass  = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? AND role='user'");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = 'user';

        header("Location: user_dashboard.php");
        exit;
    } else {
        $error = "Invalid user credentials!";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Login | Virtual Health ID</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:url("https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80") no-repeat center center fixed;
    background-size:cover;
    min-height:100vh;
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

/* Login Card */

.login-box{

    position:relative;
    z-index:2;

    width:400px;
    max-width:90%;

    background:rgba(255,255,255,.96);

    border-radius:18px;

    padding:35px;

    box-shadow:0 15px 35px rgba(0,0,0,.35);

    text-align:center;

}

.login-box h2{

    color:#0077b6;

    margin-bottom:10px;

    font-size:30px;

}

.login-box p.title{

    color:#555;

    margin-bottom:25px;

}

/* Error */

.error{

    background:#fdecea;

    color:#c62828;

    border-left:5px solid #e53935;

    padding:12px;

    border-radius:6px;

    margin-bottom:20px;

    text-align:left;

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

/* Footer */

.footer{

    margin-top:20px;

    color:#555;

    font-size:14px;

}

.footer a{

    color:#0077b6;

    text-decoration:none;

    font-weight:bold;

}

.footer a:hover{

    text-decoration:underline;

}

</style>

</head>

<body>

<div class="login-box">

<h2>🏥 User Login</h2>

<p class="title">Virtual Health ID System</p>

<?php if (!empty($error)): ?>
<div class="error">
<?= $error ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="input-group">
<label>Email Address</label>
<input type="email" name="email" required>
</div>

<div class="input-group">
<label>Password</label>
<input type="password" name="password" required>
</div>

<button type="submit">
🔐 Login
</button>

</form>

<div class="footer">
<a href="../index.php">⬅ Back to Home</a>
</div>

</div>

</body>
</html>
