<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/auth.php";
requireLogin();

if ($_SESSION['role'] !== 'doctor') {
    echo "Access denied!";
    exit;
}

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Required fields list
    $required_fields = [
        'name','email','mobile','health_id',
        'height','weight','blood_group',
        'allergies','chronic_diseases',
        'emergency_contact','treatment_details'
    ];

    // Validate all fields
    foreach ($required_fields as $field) {
        if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
            $error = "All fields are required!";
            break;
        }
    }

    if (!$error) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $mobile = trim($_POST['mobile']);
        $health_id = trim($_POST['health_id']);
        $height = trim($_POST['height']);
        $weight = trim($_POST['weight']);
        $blood_group = trim($_POST['blood_group']);
        $allergies = trim($_POST['allergies']);
        $chronic_diseases = trim($_POST['chronic_diseases']);
        $emergency_contact = trim($_POST['emergency_contact']);
        $treatment_details = trim($_POST['treatment_details']);

        // Validate user exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND health_id = ?");
        $stmt->execute([$email, $health_id]);
        $user = $stmt->fetch();

        if ($user) {
            $user_id = $user['id'];
            $doctor_id = $_SESSION['user_id']; // logged doctor

            // INSERT patient details
            $sql = "INSERT INTO patient_details
                    (user_id, doctor_id, height, weight, blood_group, allergies, chronic_diseases,
                     emergency_contact, treatment_details, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

            $stmt = $pdo->prepare($sql);

            if ($stmt->execute([
                $user_id, $doctor_id, $height, $weight, $blood_group,
                $allergies, $chronic_diseases, $emergency_contact, $treatment_details
            ])) {
                $success = "Patient details added successfully!";
            } else {
                $error = "Error saving patient details!";
            }

        } else {
            $error = "No user found with this Email and Health ID!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Patient Details | Virtual Health ID</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{

    background:url("https://images.unsplash.com/photo-1538108149393-fbbd81895907?auto=format&fit=crop&w=1600&q=80") no-repeat center center fixed;

    background-size:cover;

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    padding:40px;

    position:relative;

}

/* Dark Overlay */

body::before{
    content:"";
    position:absolute;
    inset:0;
    background:rgba(0,0,0,.55);
}

/* Form Card */

.container{

    position:relative;
    z-index:2;

    width:850px;

    background:rgba(255,255,255,.95);

    padding:35px;

    border-radius:18px;

    box-shadow:0 15px 35px rgba(0,0,0,.3);

}

h2{

    text-align:center;

    color:#0077b6;

    margin-bottom:25px;

}

/* Alerts */

.success{

    background:#d4edda;

    color:#155724;

    padding:12px;

    border-radius:8px;

    margin-bottom:15px;

}

.error{

    background:#f8d7da;

    color:#721c24;

    padding:12px;

    border-radius:8px;

    margin-bottom:15px;

}

/* Form Grid */

form{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:18px;

}

.full{

    grid-column:1/3;

}

label{

    display:block;

    margin-bottom:6px;

    font-weight:600;

    color:#333;

}

input,
textarea{

    width:100%;

    padding:12px;

    border:1px solid #ccc;

    border-radius:8px;

    font-size:15px;

    transition:.3s;

}

textarea{

    resize:vertical;

    min-height:90px;

}

input:focus,
textarea:focus{

    outline:none;

    border-color:#0077b6;

    box-shadow:0 0 8px rgba(0,119,182,.25);

}

/* Button */

.button-area{

    grid-column:1/3;

    text-align:center;

}

button{

    background:#0077b6;

    color:white;

    border:none;

    padding:14px 35px;

    font-size:17px;

    border-radius:8px;

    cursor:pointer;

    transition:.3s;

}

button:hover{

    background:#023e8a;

}

/* Back Link */

.back{

    display:block;

    text-align:center;

    margin-top:25px;

    color:#0077b6;

    text-decoration:none;

    font-weight:bold;

}

.back:hover{

    text-decoration:underline;

}

/* Mobile */

@media(max-width:768px){

.container{
    width:100%;
}

form{
    grid-template-columns:1fr;
}

.full,
.button-area{
    grid-column:1;
}

}

</style>

<script>
// Auto fetch health ID by email
function fetchHealthID(email) {
    if (email.length == 0) {
        document.getElementById('health_id').value = "";
        return;
    }
    let xhr = new XMLHttpRequest();
    xhr.open("GET", "fetch_health_id.php?email=" + encodeURIComponent(email), true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById('health_id').value = xhr.responseText;
        }
    };
    xhr.send();
}
</script>

</head>

<body>

<div class="container">

<h2>🏥 Add Patient Details</h2>

<?php if ($success): ?>
<div class="success"><?= $success ?></div>
<?php endif; ?>

<?php if ($error): ?>
<div class="error"><?= $error ?></div>
<?php endif; ?>

<form method="post">

<div>
<label>Patient Name</label>
<input type="text" name="name" required>
</div>

<div>
<label>Email</label>
<input type="email" name="email" required oninput="fetchHealthID(this.value)">
</div>

<div>
<label>Mobile</label>
<input type="text" name="mobile" required>
</div>

<div>
<label>Health ID</label>
<input type="text" name="health_id" id="health_id" readonly required>
</div>

<div>
<label>Height</label>
<input type="text" name="height" required>
</div>

<div>
<label>Weight</label>
<input type="text" name="weight" required>
</div>

<div>
<label>Blood Group</label>
<input type="text" name="blood_group" required>
</div>

<div>
<label>Emergency Contact</label>
<input type="text" name="emergency_contact" required>
</div>

<div class="full">
<label>Allergies</label>
<textarea name="allergies" required></textarea>
</div>

<div class="full">
<label>Chronic Diseases</label>
<textarea name="chronic_diseases" required></textarea>
</div>

<div class="full">
<label>Treatment Details</label>
<textarea name="treatment_details" required></textarea>
</div>

<div class="button-area">
<button type="submit">💾 Save Patient Details</button>
</div>

</form>

<a href="doctor_dashboard.php" class="back">⬅ Back to Doctor Dashboard</a>

</div>

</body>
</html>
