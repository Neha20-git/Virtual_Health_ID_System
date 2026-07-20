<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/auth.php";
requireLogin();

if ($_SESSION['role'] !== 'doctor') {
    echo "Access denied!";
    exit;
}

if (!isset($_GET['user_id'])) {
    echo "Invalid request!";
    exit;
}

$user_id = intval($_GET['user_id']);
$doctor_id = $_SESSION['user_id']; // logged doctor

// Fetching patient medical data added by this doctor
$sql = "
SELECT 
    u.id AS user_id,
    u.name,
    u.email,
    u.mobile,
    u.health_id,
    p.height,
    p.weight,
    p.blood_group,
    p.allergies,
    p.chronic_diseases,
    p.emergency_contact,
    p.treatment_details,
    p.created_at
FROM patient_details p
INNER JOIN users u ON u.id = p.user_id
WHERE p.user_id = ? AND p.doctor_id = ?
ORDER BY p.created_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id, $doctor_id]);
$records = $stmt->fetchAll();

if (!$records) {
    echo "No records found for this patient added by you!";
    exit;
}

$patient = $records[0];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Medical History | Virtual Health ID</title>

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

.page-title{

    text-align:center;

    color:white;

    font-size:38px;

    margin-bottom:30px;

}

.container{

    width:90%;

    max-width:1000px;

    margin:25px auto;

}

/* Card */

.card{

    background:rgba(255,255,255,.96);

    border-radius:18px;

    padding:30px;

    box-shadow:0 12px 30px rgba(0,0,0,.25);

    transition:.3s;

}

.card:hover{

    transform:translateY(-4px);

}

.card h3{

    color:#0077b6;

    margin-bottom:20px;

    border-bottom:2px solid #e5e5e5;

    padding-bottom:10px;

}

.card p{

    margin:10px 0;

    line-height:1.7;

    color:#333;

}

.card b{

    color:#023047;

}

/* Back Button */

.back{

    display:block;

    width:220px;

    margin:30px auto;

    text-align:center;

    text-decoration:none;

    background:#0077b6;

    color:white;

    padding:14px;

    border-radius:8px;

    font-size:16px;

    transition:.3s;

}

.back:hover{

    background:#023e8a;

}

/* Responsive */

@media(max-width:768px){

.container{

    width:95%;

}

.page-title{

    font-size:30px;

}

.card{

    padding:20px;

}

}

</style>

</head>

<body>

<h1 class="page-title">🏥 Patient Medical History</h1>

<!-- Patient Profile -->

<div class="container">

<div class="card">

<h3>👤 Patient Profile</h3>

<p><b>Name:</b> <?= htmlspecialchars($patient['name']) ?></p>

<p><b>Email:</b> <?= htmlspecialchars($patient['email']) ?></p>

<p><b>Mobile:</b> <?= htmlspecialchars($patient['mobile']) ?></p>

<p><b>Health ID:</b> <?= htmlspecialchars($patient['health_id']) ?></p>

</div>

</div>

<!-- Medical Records -->

<?php foreach ($records as $rec): ?>

<div class="container">

<div class="card">

<h3>🩺 Medical Record (<?= $rec['created_at'] ?>)</h3>

<p><b>Height:</b> <?= $rec['height'] ?></p>

<p><b>Weight:</b> <?= $rec['weight'] ?></p>

<p><b>Blood Group:</b> <?= $rec['blood_group'] ?></p>

<p><b>Allergies:</b><br>
<?= nl2br(htmlspecialchars($rec['allergies'])) ?>
</p>

<p><b>Chronic Diseases:</b><br>
<?= nl2br(htmlspecialchars($rec['chronic_diseases'])) ?>
</p>

<p><b>Emergency Contact:</b>
<?= $rec['emergency_contact'] ?>
</p>

<p><b>Treatment Details:</b><br>
<?= nl2br(htmlspecialchars($rec['treatment_details'])) ?>
</p>

</div>

</div>

<?php endforeach; ?>

<a href="view_patients.php" class="back">
⬅ Back to Patients
</a>

</body>
</html>