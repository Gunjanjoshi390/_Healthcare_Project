<?php
session_start();
include '../db.php';

if (!isset($_SESSION['doctor_id'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_SESSION['doctor_id'];

$q = mysqli_query($conn,"SELECT * FROM doctor WHERE doctor_id='$id'");
$doctor = mysqli_fetch_assoc($q);

/* UPDATE PROFILE */
if(isset($_POST['update'])){
    $name  = $_POST['name'];
    $email = $_POST['email'];

    if(!empty($_FILES['photo']['name'])){
        $photo = time()."_".$_FILES['photo']['name'];
        $path  = "../uploads/doctors/".$photo;

        if(move_uploaded_file($_FILES['photo']['tmp_name'],$path)){
            mysqli_query($conn,"
                UPDATE doctor SET
                name='$name',
                email='$email',
                photo='$photo'
                WHERE doctor_id='$id'
            ");
        }
    } else {
        mysqli_query($conn,"
            UPDATE doctor SET
            name='$name',
            email='$email'
            WHERE doctor_id='$id'
        ");
    }

    $_SESSION['msg']="✅ Profile Updated Successfully";
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Doctor Profile</title>
<style>
body{background:#efc4c4ff;font-family: "Segoe UI", Tahoma, Arial, sans-serif}
.box{
    width:400px;margin:60px auto;
    background:white;padding:20px;border-radius:8px
}
input,button{width:100%;padding:8px;margin:8px 0}
img{width:120px;height:120px;border-radius:50%;display:block;margin:auto}
button{background:#0d6efd;color:white;border:none}
</style>
</head>

<body>

<div class="box">
<h2>👤 My Profile</h2>

<img src="../uploads/doctors/<?php echo $doctor['photo'] ?: 'default.png'; ?>">

<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" value="<?php echo $doctor['name']; ?>" required>
    <input type="email" name="email" value="<?php echo $doctor['email']; ?>" required>
    <input type="file" name="photo" accept="image/*">
    <button name="update">Update Profile</button>
</form>
</div>

</body>
</html>
