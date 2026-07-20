<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/auth.php";
requireLogin();

if ($_SESSION['role'] !== 'doctor') {
    echo "Access denied!";
    exit;
}

$doctor_id = $_SESSION['user_id'];
$search = "";

/* -----------------------------
   DELETE PATIENT RECORDS
------------------------------*/
if (isset($_POST['delete_user_id'])) {
    $delete_user_id = intval($_POST['delete_user_id']);

    $del = $pdo->prepare("DELETE FROM patient_details WHERE user_id = ? AND doctor_id = ?");
    $del->execute([$delete_user_id, $doctor_id]);

    $msg = "Patient medical records deleted successfully.";
}

/* -----------------------------
   UPDATE (EDIT) PATIENT RECORD
------------------------------*/
if (isset($_POST['edit_user_id'])) {

    $edit_user_id = intval($_POST['edit_user_id']);
    $height = trim($_POST['height']);
    $weight = trim($_POST['weight']);
    $blood_group = trim($_POST['blood_group']);
    $allergies = trim($_POST['allergies']);
    $chronic_diseases = trim($_POST['chronic_diseases']);
    $emergency_contact = trim($_POST['emergency_contact']);
    $treatment_details = trim($_POST['treatment_details']);

    $update = $pdo->prepare("
        UPDATE patient_details 
        SET height=?, weight=?, blood_group=?, allergies=?, chronic_diseases=?, emergency_contact=?, treatment_details=?
        WHERE user_id=? AND doctor_id=?
    ");

    $update->execute([
        $height, $weight, $blood_group, $allergies, $chronic_diseases,
        $emergency_contact, $treatment_details, $edit_user_id, $doctor_id
    ]);

    $msg = "Patient medical details updated successfully!";
}

/* -----------------------------
   SEARCH PATIENTS
------------------------------*/
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$sql = "
    SELECT DISTINCT u.id, u.name, u.email, u.mobile, u.health_id 
    FROM users u
    INNER JOIN patient_details p ON u.id = p.user_id
    WHERE p.doctor_id = ?
";

$params = [$doctor_id];

if ($search !== "") {
    $sql .= " AND u.health_id LIKE ? ";
    $params[] = "%$search%";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$patients = $stmt->fetchAll();
?>

<!doctype html>
<html>
<head>
<title>My Patients</title>
<style>
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { padding: 10px; border: 1px solid #ccc; }
button, a.btn {
    padding: 6px 12px; background: #007bff; color: #fff;
    border: none; text-decoration: none;
}
a.delete-btn { background: #dc3545; padding: 6px 12px; color: #fff; }
a.edit-btn { background: #28a745; padding: 6px 12px; color: #fff; }
.popup {
    position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0,0,0,0.6); display: flex; justify-content: center; align-items: center;
}
.form-box {
    background: #fff; padding: 20px; width: 40%; border-radius: 10px;
}
</style>

<script>
function confirmDelete(id) {
    if (confirm("Are you sure you want to delete this patient's medical records?")) {
        document.getElementById("delete_user_id").value = id;
        document.getElementById("deleteForm").submit();
    }
}

function editPatient(id) {
    document.getElementById("popup-" + id).style.display = "flex";
}

function closePopup(id) {
    document.getElementById("popup-" + id).style.display = "none";
}
</script>

</head>
<body>

<h2>My Patients</h2>

<?php if (!empty($msg)): ?>
    <p style="color: green; font-weight: bold;"><?= $msg ?></p>
<?php endif; ?>

<form method="get">
    <input type="text" name="search" placeholder="Search by Health ID" value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
</form>

<!-- DELETE FORM -->
<form id="deleteForm" method="post">
    <input type="hidden" name="delete_user_id" id="delete_user_id">
</form>

<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Mobile</th>
        <th>Health ID</th>
        <th>Medical Details</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>

<?php if (empty($patients)): ?>
    <tr><td colspan="7">No patient details found.</td></tr>
<?php else: ?>
    <?php foreach ($patients as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= htmlspecialchars($p['email']) ?></td>
            <td><?= htmlspecialchars($p['mobile']) ?></td>
            <td><?= htmlspecialchars($p['health_id']) ?></td>

            <td><a class="btn" href="view_medical_history.php?user_id=<?= $p['id'] ?>">View</a></td>

            <td><a class="edit-btn" href="javascript:void(0)" onclick="editPatient(<?= $p['id'] ?>)">Edit</a></td>

            <td><a class="delete-btn" href="javascript:void(0)" onclick="confirmDelete(<?= $p['id'] ?>)">Delete</a></td>
        </tr>

        <!-- POPUP EDIT FORM -->
        <?php
        $getData = $pdo->prepare("SELECT * FROM patient_details WHERE user_id=? AND doctor_id=? LIMIT 1");
        $getData->execute([$p['id'], $doctor_id]);
        $details = $getData->fetch();
        ?>

        <div class="popup" id="popup-<?= $p['id'] ?>" style="display:none;">
            <div class="form-box">
                <h3>Edit Patient Details</h3>
                <form method="post">
                    <input type="hidden" name="edit_user_id" value="<?= $p['id'] ?>">

                    <label>Height</label>
                    <input type="text" name="height" value="<?= htmlspecialchars($details['height']) ?>" required>

                    <label>Weight</label>
                    <input type="text" name="weight" value="<?= htmlspecialchars($details['weight']) ?>" required>

                    <label>Blood Group</label>
                    <input type="text" name="blood_group" value="<?= htmlspecialchars($details['blood_group']) ?>" required>

                    <label>Allergies</label>
                    <textarea name="allergies" required><?= htmlspecialchars($details['allergies']) ?></textarea>

                    <label>Chronic Diseases</label>
                    <textarea name="chronic_diseases" required><?= htmlspecialchars($details['chronic_diseases']) ?></textarea>

                    <label>Emergency Contact</label>
                    <input type="text" name="emergency_contact" value="<?= htmlspecialchars($details['emergency_contact']) ?>" required>

                    <label>Treatment Details</label>
                    <textarea name="treatment_details" required><?= htmlspecialchars($details['treatment_details']) ?></textarea>

                    <br><br>
                    <button type="submit">Save Changes</button>
                    <button type="button" onclick="closePopup(<?= $p['id'] ?>)">Cancel</button>
                </form>
            </div>
        </div>

    <?php endforeach; ?>
<?php endif; ?>

</table>

<a href="doctor_dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>
