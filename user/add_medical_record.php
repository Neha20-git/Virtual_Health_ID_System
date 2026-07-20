<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
requireLogin();

$user = currentUser($pdo);

$success_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $diagnosis = trim($_POST['diagnosis']);
    $symptoms = trim($_POST['symptoms']);
    $medications = trim($_POST['medications']);
    $hospital = trim($_POST['hospital_name']);
    $doctor_name = trim($_POST['doctor_name']);
    $city = trim($_POST['city']);
    $visit_date = $_POST['visit_date'];

    // NEW FIELDS
    $followup_date = $_POST['followup_date'];
    $bp = trim($_POST['bp']);
    $sugar = trim($_POST['sugar']);
    $heart_rate = trim($_POST['heart_rate']);

    // ==============================
    // FILE UPLOAD
    // ==============================
    $prescription_file = null;

    if (!empty($_FILES['prescription']['name'])) {

        $target_dir = "../uploads/prescriptions/";

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES['prescription']['name']);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES['prescription']['tmp_name'], $target_file)) {
            $prescription_file = $filename;
        }
    }

    // ==============================
    // DATABASE INSERT
    // ==============================
    $stmt = $pdo->prepare("INSERT INTO medical_history 
        (user_id, diagnosis, symptoms, medications, hospital_name, doctor_name, city, visit_date,
         prescription_file, followup_date, bp, sugar, heart_rate)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->execute([
        $user['id'], $diagnosis, $symptoms, $medications,
        $hospital, $doctor_name, $city, $visit_date,
        $prescription_file, $followup_date, $bp, $sugar, $heart_rate
    ]);

    // SUCCESS MESSAGE
    $success_message = "Medical record added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Medical Record</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f2f4f7;
        padding: 40px;
    }
    .container {
        max-width: 600px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        margin-bottom: 25px;
    }
    label {
        font-weight: bold;
        display: block;
        margin-top: 15px;
    }
    input, textarea {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #aaa;
        border-radius: 5px;
    }
    button {
        width: 100%;
        background: #0066cc;
        color: white;
        padding: 12px;
        border: none;
        margin-top: 25px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    }
    button:hover {
        background: #004c99;
    }
    .success {
        padding: 15px;
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        border-radius: 5px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: bold;
    }
    .btn-back {
        background: #444;
        margin-top: 10px;
    }
    .btn-back:hover {
        background: #222;
    }
</style>

</head>
<body>

<div class="container">

<h2>Add Medical Details</h2>

<?php if ($success_message): ?>
    <div class="success"><?= $success_message ?></div>

    <a href="user_dashboard.php">
        <button type="button" class="btn-back">⬅ Back to Dashboard</button>
    </a>
<?php else: ?>

<form method="post" enctype="multipart/form-data">

    <label>Diagnosis *</label>
    <input type="text" name="diagnosis" required>

    <label>Symptoms *</label>
    <textarea name="symptoms" required></textarea>

    <label>Medications *</label>
    <textarea name="medications" required></textarea>

    <label>Hospital Name *</label>
    <input type="text" name="hospital_name" required>

    <label>Doctor Name *</label>
    <input type="text" name="doctor_name" required>

    <label>City of Visit *</label>
    <input type="text" name="city" required>

    <label>Visit Date *</label>
    <input type="date" name="visit_date" required>

    <label>Prescription Upload *</label>
    <input type="file" name="prescription" required>

    <label>Follow-up Date *</label>
    <input type="date" name="followup_date" required>

    <label>Blood Pressure (e.g., 120/80) *</label>
    <input type="text" name="bp" required>

    <label>Blood Sugar Level (mg/dL) *</label>
    <input type="text" name="sugar" required>

    <label>Heart Rate (bpm) *</label>
    <input type="text" name="heart_rate" required>

    <button type="submit">Save Medical Record</button>

</form>

<?php endif; ?>
</div>

</body>
</html>
