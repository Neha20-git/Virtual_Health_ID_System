<?php
session_start();
require_once "../includes/auth.php";
requireLogin();

if ($_SESSION['role'] !== 'doctor') {
    echo "Access denied!";
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Doctor Dashboard | Virtual Health ID</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{

    background:url("https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80") no-repeat center center fixed;

    background-size:cover;

}

/* Dark Overlay */

body::before{

    content:"";

    position:fixed;

    inset:0;

    background:rgba(0,0,0,.45);

    z-index:-1;

}

/* Sidebar */

.sidebar{

    width:260px;

    height:100vh;

    position:fixed;

    left:0;

    top:0;

    background:rgba(0,51,102,.95);

    color:white;

    padding:30px 0;

    box-shadow:5px 0 20px rgba(0,0,0,.3);

}

.sidebar h2{

    text-align:center;

    margin-bottom:35px;

    color:#7ee8ff;

    font-size:26px;

}

.sidebar a{

    display:block;

    padding:16px 25px;

    color:white;

    text-decoration:none;

    font-size:17px;

    transition:.3s;

    border-left:4px solid transparent;

}

.sidebar a:hover{

    background:#005f99;

    border-left:4px solid #00d4ff;

    padding-left:32px;

}

.logout{

    position:absolute;

    bottom:30px;

    width:100%;

}

/* Main */

.main{

    margin-left:280px;

    padding:50px;

}

.welcome{

    color:white;

    font-size:38px;

    margin-bottom:10px;

}

.subtitle{

    color:#d9f1ff;

    margin-bottom:35px;

    font-size:18px;

}

/* Search Card */

.search-box{

    background:rgba(255,255,255,.96);

    width:700px;

    max-width:100%;

    padding:35px;

    border-radius:18px;

    box-shadow:0 15px 35px rgba(0,0,0,.25);

}

.search-box h2{

    color:#0077b6;

    margin-bottom:20px;

}

/* Input */

input[type=text]{

    width:100%;

    padding:14px;

    border:1px solid #ccc;

    border-radius:8px;

    font-size:16px;

    margin-bottom:20px;

    transition:.3s;

}

input[type=text]:focus{

    outline:none;

    border-color:#0077b6;

    box-shadow:0 0 8px rgba(0,119,182,.3);

}

/* Button */

button{

    width:100%;

    padding:14px;

    border:none;

    background:#0077b6;

    color:white;

    font-size:17px;

    border-radius:8px;

    cursor:pointer;

    transition:.3s;

}

button:hover{

    background:#023e8a;

}

/* Info Cards */

.cards{

    display:flex;

    gap:20px;

    margin-top:35px;

    flex-wrap:wrap;

}

.card{

    width:220px;

    background:rgba(255,255,255,.95);

    padding:20px;

    border-radius:15px;

    text-align:center;

    box-shadow:0 10px 20px rgba(0,0,0,.2);

    transition:.3s;

}

.card:hover{

    transform:translateY(-6px);

}

.card h3{

    color:#0077b6;

    margin-bottom:10px;

}

.card p{

    color:#555;

    font-size:15px;

}

/* Responsive */

@media(max-width:900px){

.sidebar{

    width:220px;

}

.main{

    margin-left:230px;

    padding:25px;

}

}

@media(max-width:700px){

.sidebar{

    position:relative;

    width:100%;

    height:auto;

}

.logout{

    position:relative;

    bottom:0;

}

.main{

    margin-left:0;

}

.search-box{

    width:100%;

}

.cards{

    justify-content:center;

}

}

</style>

</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

<h2>🩺 Doctor Panel</h2>

<a href="doctor_dashboard.php">🔍 Search Patient</a>

<a href="view_patients.php">👨‍⚕️ View My Patients</a>

<a href="add_patient_details.php">📝 Add Patient Details</a>

<a href="../index.php" class="logout">🚪 Logout</a>

</div>

<!-- Main Content -->

<div class="main">

<h1 class="welcome">Welcome, Doctor 👨‍⚕️</h1>

<p class="subtitle">
Virtual Health ID Management System
</p>

<div class="search-box">

<h2>🔍 Search Patient by Health ID</h2>

<form action="search_patient.php" method="get">

<input
type="text"
name="health_id"
placeholder="Enter Patient Health ID"
required>

<button type="submit">
Search Patient
</button>

</form>

</div>

<div class="cards">

<div class="card">
<h3>👨‍⚕️ Patients</h3>
<p>Search and access patient records instantly.</p>
</div>

<div class="card">
<h3>📝 Medical Notes</h3>
<p>Add diagnoses, allergies and treatment details.</p>
</div>

<div class="card">
<h3>🩺 Health Records</h3>
<p>Maintain secure digital health records.</p>
</div>

</div>

</div>

</body>
</html>