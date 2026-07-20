<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = "user";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $gender   = $_POST['gender'];
    $dob      = $_POST['dob'] ?? '';
    $blood_group = $_POST['blood_group'] ?? '';
    $mobile   = trim($_POST['mobile']);
    $city     = $_POST['city'] ?? '';
    $state    = $_POST['state'] ?? '';
    $country  = $_POST['country'] ?? '';

    // Calculate age
    $age = null;
    if (!empty($dob)) {
        $birthDate = new DateTime($dob);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
    }

    // Photo Upload
    $photo_file = null;
    if (!empty($_FILES['photo']['name'])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $filename = time() . "_" . basename($_FILES['photo']['name']);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
            $photo_file = $filename;
        }
    }

    // Generate unique Health ID: 2 letters + 5 digits
    $alpha = strtoupper(chr(rand(65, 90)) . chr(rand(65, 90)));
    $digits = rand(10000, 99999);
    $health_id = $alpha . $digits;

    // Insert into database
    $stmt = $pdo->prepare("INSERT INTO users 
        (name, email, password, gender, dob, age, blood_group, mobile, current_city, state, country, health_id, role, photo) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->execute([
        $name, $email, password_hash($password, PASSWORD_DEFAULT), $gender, $dob, $age,
        $blood_group, $mobile, $city, $state, $country, $health_id, $role, $photo_file
    ]);

    // After saving — show blank page with success message
    echo "
    <html>
    <head><title>Registration Successful</title></head>
    <body style='font-family: Arial; text-align:center; padding-top:80px;'>

        <h2 style='color:green;'>✔ Successfully Registered!</h2>
        <p style='font-size:20px;'>Your Unique Health ID:</p>
        <h1 style='color:#333;'>$health_id</h1>

        <br><br>
        <a href='../index.php'>
            <button style='padding:10px 20px; font-size:18px; cursor:pointer;'>Back to Home</button>
        </a>

    </body>
    </html>
    ";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Registration | Virtual Health ID</title>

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

    padding:40px 20px;

    position:relative;

}

body::before{

    content:"";

    position:fixed;

    inset:0;

    background:rgba(0,0,0,.5);

    z-index:-1;

}


/* Registration Card */

.container{

    width:900px;

    max-width:100%;

    margin:auto;

    background:rgba(255,255,255,.96);

    padding:35px;

    border-radius:20px;

    box-shadow:0 15px 35px rgba(0,0,0,.35);

}


h2{

    text-align:center;

    color:#0077b6;

    font-size:32px;

    margin-bottom:30px;

}


/* Form Layout */

form{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:20px;

}


.field{

    display:flex;

    flex-direction:column;

}


.full{

    grid-column:1/3;

}


label{

    font-weight:600;

    margin-bottom:7px;

    color:#333;

}


input,
select{

    padding:12px;

    border:1px solid #ccc;

    border-radius:8px;

    font-size:15px;

}


input:focus,
select:focus{

    outline:none;

    border-color:#0077b6;

    box-shadow:0 0 8px rgba(0,119,182,.25);

}


input[type=file]{

    background:#f8f9fa;

}


/* Button */

button{

    grid-column:1/3;

    padding:14px;

    background:#0077b6;

    color:white;

    border:none;

    border-radius:8px;

    font-size:17px;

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

    margin-top:20px;

    text-decoration:none;

    color:#0077b6;

    font-weight:bold;

}


.back:hover{

    text-decoration:underline;

}


/* Responsive */

@media(max-width:768px){

form{

    grid-template-columns:1fr;

}


.full,
button{

    grid-column:1;

}

}

</style>

</head>


<body>


<div class="container">


<h2>🏥 User Registration</h2>


<form method="post" enctype="multipart/form-data">


<div class="field">

<label>Name</label>

<input type="text" name="name" required>

</div>



<div class="field">

<label>Email</label>

<input type="email" name="email" required>

</div>



<div class="field">

<label>Password</label>

<input type="password" name="password" required>

</div>



<div class="field">

<label>Gender</label>

<select name="gender" required>

<option value="">Select</option>

<option value="Male">Male</option>

<option value="Female">Female</option>

<option value="Other">Other</option>

</select>

</div>



<div class="field">

<label>Date of Birth</label>

<input type="date" name="dob" required>

</div>



<div class="field">

<label>Age</label>

<input type="number" name="age" readonly>

</div>



<div class="field">

<label>Blood Group</label>

<input type="text" name="blood_group">

</div>



<div class="field">

<label>Mobile Number</label>

<input type="text" name="mobile" required>

</div>



<div class="field">

<label>City</label>

<input type="text" name="city">

</div>



<div class="field">

<label>State</label>

<input type="text" name="state">

</div>



<div class="field">

<label>Country</label>

<input type="text" name="country">

</div>



<div class="field full">

<label>Upload Photo</label>

<input type="file" name="photo" accept="image/*">

</div>



<button type="submit">

✨ Register Account

</button>


</form>



<script>

// Auto-calculate age
document.querySelector('input[name=\"dob\"]').addEventListener('change', function(){

    const dob = new Date(this.value);

    const today = new Date();

    let age = today.getFullYear() - dob.getFullYear();

    const m = today.getMonth() - dob.getMonth();

    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;

    document.querySelector('input[name=\"age\"]').value = age;

});

</script>
<a href="../index.php" class="back">
⬅ Back to Home
</a>
</div>
</body>
</html>
