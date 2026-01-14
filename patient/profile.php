<?php
session_start();
include '../db.php';

if (!isset($_SESSION['patient_id'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_SESSION['patient_id'];

$q = mysqli_query($conn,"SELECT * FROM patient WHERE patient_id='$id'");
$patient = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {

    $name  = $_POST['name'];
    $age   = $_POST['age'];
    $email = $_POST['email'];

    if (!empty($_FILES['photo']['name'])) {

        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo = time().".".$ext;
        $folder = "../uploads/patients/";
        $path = $folder.$photo;

        if (!is_dir($folder)) {
            mkdir($folder,0777,true);
        }

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $path)) {

            mysqli_query($conn,"
                UPDATE patient SET
                name='$name',
                age='$age',
                email='$email',
                photo='$photo'
                WHERE patient_id='$id'
            ");
        }

    } else {
        mysqli_query($conn,"
            UPDATE patient SET
            name='$name',
            age='$age',
            email='$email'
            WHERE patient_id='$id'
        ");
    }

    $_SESSION['msg'] = "Profile Updated";
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<style>
body{background:#efc4c4ff;font-family: "Segoe UI", Tahoma, Arial, sans-serif}
.box{width:400px;margin:60px auto;background:white;padding:20px;border-radius:8px}
img{width:120px;height:120px;border-radius:50%;display:block;margin:auto}
input,button{width:100%;padding:8px;margin:8px 0}
button{background:#0d6efd;color:white;border:none}
</style>
</head>
<body>

<div class="box">
<h2>👤 My Profile</h2>

<img src="../uploads/patients/<?php echo $patient['photo'] ?: 'default.png'; ?>?v=<?php echo time(); ?>">

<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" value="<?php echo $patient['name']; ?>" required>
    <input type="number" name="age" value="<?php echo $patient['age']; ?>" required>
    <input type="email" name="email" value="<?php echo $patient['email']; ?>" required>
    <input type="file" name="photo" accept="image/*">
    <button name="update">Update Profile</button>
</form>
</div>

</body>
</html>
