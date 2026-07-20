<?php
require_once "../includes/config.php";
require_once '../includes/auth.php';
require_once "../includes/functions.php";

requireLogin();

$user = currentUser($pdo);

$updated = false;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $dob   = $_POST['dob'];
    $gender = $_POST['gender'];
    $blood_group = trim($_POST['blood_group']);
    $mobile = trim($_POST['mobile']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $country = trim($_POST['country']);


    // Calculate Age
    $age = 0;

    if (!empty($dob)) {

        $age = date_diff(
            date_create($dob),
            date_create('today')
        )->y;

    }


    // Keep old photo if no new photo uploaded
    $photo = $user['photo'];


    if (!empty($_FILES['photo']['tmp_name'])) {

        $ext = pathinfo(
            $_FILES['photo']['name'],
            PATHINFO_EXTENSION
        );

        $photo = time() . "_profile." . $ext;


        $uploadDir = "../uploads/";


        if (!is_dir($uploadDir)) {

            mkdir($uploadDir, 0777, true);

        }


        move_uploaded_file(
            $_FILES['photo']['tmp_name'],
            $uploadDir . $photo
        );

    }



    // Update User Details
    $stmt = $pdo->prepare("
        UPDATE users SET
        name=?,
        email=?,
        dob=?,
        age=?,
        gender=?,
        blood_group=?,
        mobile=?,
        current_city=?,
        state=?,
        country=?,
        photo=?
        WHERE id=?
    ");


    $stmt->execute([

        $name,
        $email,
        $dob,
        $age,
        $gender,
        $blood_group,
        $mobile,
        $city,
        $state,
        $country,
        $photo,
        $user['id']

    ]);



    // Refresh session
    $_SESSION['user'] = currentUser($pdo);

    $user = $_SESSION['user'];


    $updated = true;

}

?>

<!doctype html>
<html lang="en">

<head>

<meta charset="utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Profile | Virtual Health ID</title>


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

    display:flex;

    justify-content:center;

    align-items:center;

    padding:40px;

}


body::before{

    content:"";

    position:fixed;

    inset:0;

    background:rgba(0,0,0,0.45);

    z-index:-1;

}



.container{

    width:850px;

    max-width:100%;

    background:white;

    border-radius:18px;

    padding:35px;

    box-shadow:0 15px 35px rgba(0,0,0,.3);

}



h2{

    text-align:center;

    color:#0077b6;

    font-size:30px;

    margin-bottom:30px;

}



/* Success Message */

.success-box{

    background:#d4edda;

    color:#155724;

    padding:15px;

    border-left:6px solid #28a745;

    border-radius:8px;

    text-align:center;

    margin-bottom:20px;

}



.success-box a{

    display:inline-block;

    margin-top:10px;

    padding:10px 18px;

    background:#28a745;

    color:white;

    text-decoration:none;

    border-radius:6px;

}




form{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:20px;

}



label{

    font-weight:600;

    color:#333;

}



input,
select{

    width:100%;

    padding:12px;

    margin-top:7px;

    border:1px solid #ccc;

    border-radius:8px;

    font-size:15px;

}



input:focus,
select:focus{

    outline:none;

    border-color:#0077b6;

}



input[type="file"]{

    background:#f5f5f5;

}



.full{

    grid-column:1/3;

}



button{

    grid-column:1/3;

    padding:14px;

    border:none;

    border-radius:8px;

    background:#0077b6;

    color:white;

    font-size:17px;

    cursor:pointer;

}



button:hover{

    background:#023e8a;

}



.back-btn{

    display:block;

    text-align:center;

    margin-top:20px;

    padding:12px;

    background:#555;

    color:white;

    text-decoration:none;

    border-radius:8px;

}



.back-btn:hover{

    background:#333;

}



@media(max-width:700px){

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


<h2>👤 Edit Profile</h2>



<?php if ($updated): ?>

<div class="success-box">

✔ Profile updated successfully!

<br><br>

<a href="user_dashboard.php">

⬅ Back to Dashboard

</a>

</div>

<?php endif; ?>




<form method="post" enctype="multipart/form-data">


<label>
Name
<input 
type="text"
name="name"
value="<?= esc($user['name']) ?>"
required>
</label>



<label>
Email
<input 
type="email"
name="email"
value="<?= esc($user['email']) ?>"
required>
</label>



<label>
Health ID (Read Only)
<input 
type="text"
value="<?= esc($user['health_id']) ?>"
readonly>
</label>



<label>
Date of Birth
<input 
type="date"
name="dob"
value="<?= esc($user['dob']) ?>"
required>
</label>



<label>
Age
<input 
type="number"
name="age"
value="<?= esc($user['age']) ?>"
readonly>
</label>



<label>
Gender

<select name="gender">

<option value="Male" <?= ($user['gender']=="Male")?'selected':'' ?>>
Male
</option>

<option value="Female" <?= ($user['gender']=="Female")?'selected':'' ?>>
Female
</option>

<option value="Other" <?= ($user['gender']=="Other")?'selected':'' ?>>
Other
</option>

</select>

</label>




<label>
Blood Group

<input 
name="blood_group"
value="<?= esc($user['blood_group']) ?>"
required>

</label>



<label>
Mobile

<input 
name="mobile"
value="<?= esc($user['mobile']) ?>"
required>

</label>



<label>
City

<input 
name="city"
value="<?= esc($user['current_city']) ?>">

</label>



<label>
State

<input 
name="state"
value="<?= esc($user['state']) ?>">

</label>



<label>
Country

<input 
name="country"
value="<?= esc($user['country']) ?>">

</label>




<label class="full">

Update Photo (Optional)

<input 
type="file"
name="photo"
accept="image/*">

</label>




<button type="submit">

💾 Save Changes

</button>


</form>



<a href="user_dashboard.php" class="back-btn">

⬅ Back to Dashboard

</a>



</div>


</body>

</html>