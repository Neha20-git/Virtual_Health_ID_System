<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/auth.php";
requireLogin();

if ($_SESSION['role'] !== 'doctor') {
    echo "Access denied!";
    exit;
}

$patient = null;
$records = [];

// Base URL for uploaded files → ALWAYS WORKS
$base_url = "http://localhost/virtual_health_id/uploads/";

if (isset($_GET['health_id'])) {
    $health_id = trim($_GET['health_id']);

    // Fetch patient details
    $stmt = $pdo->prepare("SELECT * FROM users WHERE health_id = ?");
    $stmt->execute([$health_id]);
    $patient = $stmt->fetch();

    if ($patient) {
        // Fetch medical history
        $stmt2 = $pdo->prepare("SELECT * FROM medical_history WHERE user_id = ? ORDER BY visit_date DESC");
        $stmt2->execute([$patient['id']]);
        $records = $stmt2->fetchAll();
    }
}
?>
<!doctype html>
<html>
<head>
<title>Search Patient</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{

    background:url("https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80") no-repeat center center fixed;

    background-size:cover;

    min-height:100vh;

    padding:40px;

    position:relative;

}

body::before{

    content:"";

    position:fixed;

    inset:0;

    background:rgba(0,0,0,.45);

    z-index:-1;

}

.container{

    width:95%;

    max-width:1000px;

    margin:auto;

}

.title{

    color:white;

    text-align:center;

    font-size:38px;

    margin-bottom:30px;

}

/* Search Box */

.search-box{

    background:rgba(255,255,255,.96);

    padding:25px;

    border-radius:18px;

    box-shadow:0 12px 30px rgba(0,0,0,.25);

    margin-bottom:30px;

}

.search-box h2{

    color:#0077b6;

    margin-bottom:20px;

}

.search-form{

    display:flex;

    gap:15px;

}

.search-form input{

    flex:1;

    padding:14px;

    border:1px solid #ccc;

    border-radius:8px;

    font-size:16px;

}

.search-form input:focus{

    outline:none;

    border-color:#0077b6;

    box-shadow:0 0 8px rgba(0,119,182,.3);

}

.search-form button{

    background:#0077b6;

    color:white;

    border:none;

    padding:14px 28px;

    border-radius:8px;

    cursor:pointer;

    font-size:16px;

    transition:.3s;

}

.search-form button:hover{

    background:#023e8a;

}

/* Patient Card */

.card{

    background:rgba(255,255,255,.96);

    border-radius:18px;

    padding:30px;

    box-shadow:0 12px 30px rgba(0,0,0,.25);

}

.card h3{

    color:#0077b6;

    margin-bottom:20px;

    border-bottom:2px solid #e5e5e5;

    padding-bottom:10px;

}

/* Record Box */

.record-box{

    background:#f8fbff;

    border-left:5px solid #0077b6;

    border-radius:10px;

    padding:20px;

    margin-top:20px;

    box-shadow:0 4px 12px rgba(0,0,0,.08);

}

.record-box p{

    margin:8px 0;

    line-height:1.6;

}

.record-box b{

    color:#023047;

}

.record-box a{

    color:#0077b6;

    text-decoration:none;

    font-weight:bold;

}

.record-box a:hover{

    text-decoration:underline;

}

/* Back Button */

.back{

    display:inline-block;

    margin-top:25px;

    background:#0077b6;

    color:white;

    text-decoration:none;

    padding:12px 25px;

    border-radius:8px;

    transition:.3s;

}

.back:hover{

    background:#023e8a;

}

/* Mobile */

@media(max-width:768px){

.search-form{

    flex-direction:column;

}

.search-form button{

    width:100%;

}

}

</style>

</head>

<body>

<div class="container">

<h1 class="title">🏥 Search Patient Records</h1>

<div class="search-box">

<h2>Search Patient by Health ID</h2>

<form action="" method="get" class="search-form">

<input type="text"
name="health_id"
placeholder="Enter Health ID"
required>

<button type="submit">
🔍 Search
</button>

</form>

</div>

<?php if ($patient): ?>

<div class="card">

<h3>👤 Patient Details</h3>

<p><b>Name:</b> <?= htmlspecialchars($patient['name']) ?></p>

<p><b>Email:</b> <?= htmlspecialchars($patient['email']) ?></p>

<p><b>Mobile:</b> <?= htmlspecialchars($patient['mobile']) ?></p>

<p><b>Health ID:</b> <?= htmlspecialchars($patient['health_id']) ?></p>

<h3 style="margin-top:30px;">🩺 Medical History</h3>

<?php if (count($records) > 0): ?>

<?php foreach ($records as $rec): ?>

<div class="record-box">

<p><b>Visit Date:</b> <?= htmlspecialchars($rec['visit_date']) ?></p>

<p><b>Follow-up Date:</b> <?= htmlspecialchars($rec['followup_date']) ?></p>

<p><b>Added On:</b> <?= htmlspecialchars($rec['added_on']) ?></p>

<p><b>Diagnosis:</b> <?= htmlspecialchars($rec['diagnosis']) ?></p>

<p><b>Symptoms:</b> <?= $rec['symptoms'] ? htmlspecialchars($rec['symptoms']) : 'No symptoms recorded' ?></p>

<p><b>Medications:</b> <?= $rec['medications'] ? htmlspecialchars($rec['medications']) : 'No medications recorded' ?></p>

<p><b>Hospital Name:</b> <?= $rec['hospital_name'] ? htmlspecialchars($rec['hospital_name']) : 'N/A' ?></p>

<p><b>Doctor Name:</b> <?= $rec['doctor_name'] ? htmlspecialchars($rec['doctor_name']) : 'N/A' ?></p>

<p><b>City:</b> <?= $rec['city'] ? htmlspecialchars($rec['city']) : 'N/A' ?></p>

<p><b>Blood Pressure:</b> <?= $rec['bp'] ? htmlspecialchars($rec['bp']) : 'N/A' ?></p>

<p><b>Sugar:</b> <?= $rec['sugar'] ? htmlspecialchars($rec['sugar']) : 'N/A' ?></p>

<p><b>Heart Rate:</b> <?= $rec['heart_rate'] ? htmlspecialchars($rec['heart_rate']) : 'N/A' ?></p>

<p><b>Prescription Image/File:</b><br>

<?php
if (!empty($rec['prescription_file'])) {
    $base_url = "http://localhost/virtual_health_id/uploads/prescriptions/";
    $file_url = $base_url . $rec['prescription_file'];
    $ext = strtolower(pathinfo($file_url, PATHINFO_EXTENSION));

    echo "<a href='$file_url' target='_blank'>📄 View File</a>";

} else {
    echo "No file uploaded";
}
?>

</p>

</div>

<?php endforeach; ?>

<?php else: ?>

<p>No medical history available.</p>

<?php endif; ?>

</div>

<?php endif; ?>

<a href="doctor_dashboard.php" class="back">
⬅ Back to Dashboard
</a>

</div>

</body>
</html>
