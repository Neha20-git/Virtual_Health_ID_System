<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
requireLogin();

// Get logged-in user details
$user = currentUser($pdo);

// Fetch medical history of this user
$stmt = $pdo->prepare("SELECT * FROM medical_history WHERE user_id=? ORDER BY visit_date DESC");
$stmt->execute([$user['id']]);
$history = $stmt->fetchAll();
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>My Medical History</title>
<style>
.container {
    max-width: 850px;
    margin: 40px auto;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
}
.record-box {
    border: 1px solid #ccc;
    padding: 15px;
    margin: 15px 0;
    background: #f9f9f9;
    border-radius: 8px;
}
h2 { text-align: center; }
</style>
</head>

<body>

<div class="container">
    <h2>Your Medical History</h2>

    <?php if (empty($history)): ?>
        <p>No medical history found.</p>

    <?php else: ?>
        <?php foreach ($history as $row): ?>
        <div class="record-box">
            <p><b>Diagnosis:</b> <?= htmlspecialchars($row['diagnosis']) ?></p>
            <p><b>Symptoms:</b> <?= nl2br(htmlspecialchars($row['symptoms'])) ?></p>
            <p><b>Medications:</b> <?= nl2br(htmlspecialchars($row['medications'])) ?></p>
            <p><b>Hospital:</b> <?= htmlspecialchars($row['hospital_name']) ?></p>
            <p><b>Doctor:</b> <?= htmlspecialchars($row['doctor_name']) ?></p>
            <p><b>City of Visit:</b> <?= htmlspecialchars($row['city']) ?></p>
            <p><b>Visit Date:</b> <?= htmlspecialchars($row['visit_date']) ?></p>

            <!-- NEW FIELDS DISPLAY -->
            <?php if (!empty($row['followup_date'])): ?>
                <p><b>Follow-up Date:</b> <?= htmlspecialchars($row['followup_date']) ?></p>
            <?php endif; ?>

            <?php if (!empty($row['bp'])): ?>
                <p><b>Blood Pressure:</b> <?= htmlspecialchars($row['bp']) ?></p>
            <?php endif; ?>

            <?php if (!empty($row['sugar'])): ?>
                <p><b>Blood Sugar:</b> <?= htmlspecialchars($row['sugar']) ?></p>
            <?php endif; ?>

            <?php if (!empty($row['heart_rate'])): ?>
                <p><b>Heart Rate:</b> <?= htmlspecialchars($row['heart_rate']) ?> bpm</p>
            <?php endif; ?>

            <!-- PRESCRIPTION FILE LINK -->
            <?php if (!empty($row['prescription_file'])): ?>
                <p><b>Prescription:</b> 
                    <a href="../uploads/prescriptions/<?= htmlspecialchars($row['prescription_file']) ?>" target="_blank">
                        View File
                    </a>
                </p>
            <?php endif; ?>

            <p><b>Added On:</b> <?= htmlspecialchars($row['added_on']) ?></p>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <br>
    <a href="user_dashboard.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>
