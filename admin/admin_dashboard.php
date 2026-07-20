<?php
session_start();
require_once "../includes/config.php"; 

// ADMIN PROTECTION
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "Access Denied!";
    exit;
}

// ==========================
// DASHBOARD DATA QUERIES
// ==========================

// Total Users (Doctors + Users)
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// Active Users Only
$activeUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// Users by category
$totalNormalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalDoctors     = $pdo->query("SELECT COUNT(*) FROM users WHERE role='doctor'")->fetchColumn();

// ==========================
// FETCH ALL USERS
$users = $pdo->query("
    SELECT name, health_id, mobile
    FROM users
    WHERE role='user'
    ORDER BY id DESC
")->fetchAll(PDO::FETCH_ASSOC);

// FETCH ALL DOCTORS
$doctors = $pdo->query("
    SELECT name, mobile
    FROM users
    WHERE role='doctor'
    ORDER BY id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard | Virtual Health ID</title>

    <style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#eef5fb;
}

/* Header */

.header{
    background:linear-gradient(90deg,#0077b6,#0096c7);
    color:white;
    padding:22px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 15px rgba(0,0,0,.2);
}

.header h1{
    font-size:28px;
}

.logout{
    text-decoration:none;
    background:#fff;
    color:#0077b6;
    padding:10px 22px;
    border-radius:8px;
    font-weight:bold;
    transition:.3s;
}

.logout:hover{
    background:#023e8a;
    color:white;
}

/* Container */

.container{
    width:92%;
    margin:30px auto;
}

/* Dashboard Cards */

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
}

.card{
    background:white;
    border-radius:15px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card h3{
    color:#0077b6;
    margin-bottom:15px;
    font-size:22px;
}

.value{
    font-size:40px;
    color:#023047;
    font-weight:bold;
}

/* Buttons */

.actions{
    margin-top:15px;
}

.actions button{
    width:100%;
    padding:12px;
    margin:8px 0;
    border:none;
    border-radius:8px;
    background:#0077b6;
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
}

.actions button:hover{
    background:#023e8a;
}

/* Tables */

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table th{
    background:#0077b6;
    color:white;
    padding:14px;
}

table td{
    padding:14px;
    border-bottom:1px solid #ddd;
}

table tr:nth-child(even){
    background:#f7fbff;
}

table tr:hover{
    background:#e8f4ff;
}

/* Hidden */

.hidden{
    display:none;
}

/* Section Cards */

.section-card{
    margin-top:35px;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.section-card h3{
    color:#0077b6;
    margin-bottom:15px;
}

/* Responsive */

@media(max-width:768px){

.header{
    flex-direction:column;
    gap:15px;
    text-align:center;
}

.container{
    width:95%;
}

}

    </style>

    <script>
        function toggleVisibility(id) {
            const element = document.getElementById(id);
            if (element.classList.contains('hidden')) {
                element.classList.remove('hidden');
            } else {
                element.classList.add('hidden');
            }
        }
    </script>

</head>

<body>

<div class="header">

    <h1>🏥 Virtual Health ID - Admin Dashboard</h1>

    <a href="../index.php" class="logout">Logout</a>

</div>

<div class="container">

<div class="grid">

<div class="card">

<h3>👥 Total Users</h3>

<div class="value"><?= $totalUsers ?></div>

</div>

<div class="card">

<h3>🆔 Active Health IDs</h3>

<div class="value"><?= $activeUsers ?></div>

</div>

<div class="card">

<h3>📊 User Statistics</h3>

<p><strong>Normal Users :</strong> <?= $totalNormalUsers ?></p>

<p><strong>Doctors :</strong> <?= $totalDoctors ?></p>

<div class="actions">

<button onclick="toggleVisibility('usersTable')">
👤 View Registered Users
</button>

<button onclick="toggleVisibility('doctorsTable')">
🩺 View Registered Doctors
</button>

</div>

</div>

</div>

<!-- USERS TABLE -->

<div class="section-card hidden" id="usersTable">

<h3>👤 Registered Users</h3>

<table>

<tr>

<th>Name</th>

<th>Health ID</th>

<th>Mobile</th>

</tr>

<?php if (empty($users)): ?>

<tr>

<td colspan="3">No users registered.</td>

</tr>

<?php else: ?>

<?php foreach ($users as $user): ?>

<tr>

<td><?= htmlspecialchars($user['name']) ?></td>

<td><?= htmlspecialchars($user['health_id']) ?></td>

<td><?= htmlspecialchars($user['mobile']) ?></td>

</tr>

<?php endforeach; ?>

<?php endif; ?>

</table>

</div>

<!-- DOCTORS TABLE -->

<div class="section-card hidden" id="doctorsTable">

<h3>🩺 Registered Doctors</h3>

<table>

<tr>

<th>Name</th>

<th>Mobile</th>

</tr>

<?php if (empty($doctors)): ?>

<tr>

<td colspan="2">No doctors registered.</td>

</tr>

<?php else: ?>

<?php foreach ($doctors as $doc): ?>

<tr>

<td><?= htmlspecialchars($doc['name']) ?></td>

<td><?= htmlspecialchars($doc['mobile']) ?></td>

</tr>

<?php endforeach; ?>

<?php endif; ?>

</table>

</div>

</div>

</body>
</html>