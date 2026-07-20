<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireLogin();

$user = currentUser($pdo);
?>
<?php if (isset($_GET['updated'])): ?>
<div class="alert-success" style="max-width:900px;margin:20px auto;padding:10px;background:#2ecc71;color:#fff;border-radius:5px;text-align:center;">
    Profile Updated Successfully!
</div>
<?php endif; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard | Virtual Health ID</title>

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
    position:relative;
    padding:40px 20px;
}

body::before{
    content:"";
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.45);
    z-index:-1;
}

.dashboard{

    max-width:1100px;

    margin:auto;

    background:rgba(255,255,255,.96);

    border-radius:20px;

    overflow:hidden;

    box-shadow:0 15px 35px rgba(0,0,0,.35);

}

/* Header */

.header{

    background:linear-gradient(135deg,#0077b6,#00b4d8);

    color:white;

    padding:35px;

    text-align:center;

}

.header h2{

    font-size:32px;

    margin-bottom:10px;

}

.health-id{

    display:inline-block;

    background:rgba(255,255,255,.2);

    padding:10px 20px;

    border-radius:30px;

    font-size:17px;

}

/* Profile */

.profile{

    display:flex;

    flex-wrap:wrap;

    justify-content:center;

    align-items:center;

    gap:35px;

    padding:35px;

}

.photo-box{

    text-align:center;

}

.photo-box img{

    width:190px;

    height:190px;

    border-radius:50%;

    border:6px solid #0077b6;

    object-fit:cover;

    box-shadow:0 8px 20px rgba(0,0,0,.25);

}

/* Info Card */

.info-box{

    flex:1;

    min-width:350px;

}

.info-box h3{

    color:#0077b6;

    margin-bottom:15px;

    border-bottom:3px solid #0077b6;

    display:inline-block;

    padding-bottom:6px;

}

.info-box table{

    width:100%;

    border-collapse:collapse;

}

.info-box td{

    padding:12px;

    border-bottom:1px solid #e6e6e6;

}

.info-box td:first-child{

    width:35%;

    font-weight:bold;

    color:#023047;

}

/* Menu */

.menu{

    display:grid;

    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));

    gap:20px;

    padding:30px;

}

.menu a{

    text-decoration:none;

    text-align:center;

    padding:18px;

    border-radius:12px;

    color:white;

    font-size:17px;

    font-weight:600;

    transition:.3s;

    box-shadow:0 6px 15px rgba(0,0,0,.2);

}

.menu a:nth-child(1){

    background:#0077b6;

}

.menu a:nth-child(2){

    background:#00b894;

}

.menu a:nth-child(3){

    background:#6c5ce7;

}

.menu a:nth-child(4){

    background:#f39c12;

}

.menu a.logout{

    background:#e74c3c;

}

.menu a:hover{

    transform:translateY(-4px);

    opacity:.95;

}

/* Responsive */

@media(max-width:768px){

.profile{

    flex-direction:column;

}

.header h2{

    font-size:26px;

}

.photo-box img{

    width:160px;

    height:160px;

}

}

</style>

</head>

<body>

<div class="dashboard">

    <!-- Header -->

    <div class="header">

        <h2>👋 Welcome, <?= htmlspecialchars($user['name']) ?></h2>

        <div class="health-id">
            <strong>Health ID:</strong>
            <?= htmlspecialchars($user['health_id']) ?>
        </div>

    </div>

    <!-- Profile Section -->

    <div class="profile">

        <div class="photo-box">

            <?php if (!empty($user['photo'])): ?>

                <img src="../uploads/<?= htmlspecialchars($user['photo']) ?>" alt="User Photo">

            <?php else: ?>

                <p>No Photo Uploaded</p>

            <?php endif; ?>

        </div>

        <div class="info-box">

            <h3>👤 Personal Information</h3>

            <table>

                <tr><td>Name</td><td><?= htmlspecialchars($user['name']) ?></td></tr>

                <tr><td>Email</td><td><?= htmlspecialchars($user['email']) ?></td></tr>

                <tr><td>Gender</td><td><?= htmlspecialchars($user['gender']) ?></td></tr>

                <tr><td>Date of Birth</td><td><?= htmlspecialchars($user['dob']) ?></td></tr>

                <tr><td>Age</td><td><?= htmlspecialchars($user['age']) ?></td></tr>

                <tr><td>Blood Group</td><td><?= htmlspecialchars($user['blood_group']) ?></td></tr>

                <tr><td>Mobile Number</td><td><?= htmlspecialchars($user['mobile']) ?></td></tr>

                <tr><td>City</td><td><?= htmlspecialchars($user['current_city']) ?></td></tr>

                <tr><td>State</td><td><?= htmlspecialchars($user['state']) ?></td></tr>

                <tr><td>Country</td><td><?= htmlspecialchars($user['country']) ?></td></tr>

            </table>

        </div>

    </div>

    <!-- Dashboard Menu -->

    <div class="menu">

        <a href="health_card.php">
            🪪 Health Card
        </a>

        <a href="add_medical_record.php">
            ➕ Add Medical Record
        </a>

        <a href="view_medical_history.php">
            📋 View Medical History
        </a>

        <a href="../index.php" class="logout">
            🚪 Logout
        </a>

    </div>

</div>

</body>
</html>

