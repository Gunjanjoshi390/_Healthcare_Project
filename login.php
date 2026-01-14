<?php
session_start();
include 'db.php';
$error = "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Healthcare Login</title>

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <h2>Healthcare Login</h2>

    <?php
    if ($error != "") {
        echo "<p style='color:red'>$error</p>";
    }
    ?>

    <form method="post">

        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <label>Role</label><br>
        <select name="role" required>
            <option value="patient">Patient</option>
            <option value="doctor">Doctor</option>
        </select><br><br>

        <button type="submit" name="login">Login</button>
    </form>

    <!-- ✅ REGISTER OPTION (IMPORTANT) -->
    <p style="margin-top:15px;">
        New user?  
        <a href="register.php"><b>Register here</b></a>
    </p>

</div>

<?php
if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($role == "patient") {

        $q = mysqli_query($conn,
            "SELECT * FROM patient WHERE email='$email' AND password='$password'"
        );

        if (mysqli_num_rows($q) == 1) {
            $row = mysqli_fetch_assoc($q);
            $_SESSION['patient_id'] = $row['patient_id'];
            header("Location: patient/dashboard.php");
            exit();
        } else {
            $error = "Invalid Patient Login";
        }
    }

    if ($role == "doctor") {

        $q = mysqli_query($conn,
            "SELECT * FROM doctor WHERE email='$email' AND password='$password'"
        );

        if (mysqli_num_rows($q) == 1) {
            $row = mysqli_fetch_assoc($q);
            $_SESSION['doctor_id'] = $row['doctor_id'];
            header("Location: doctor/dashboard.php");
            exit();
        } else {
            $error = "Invalid Doctor Login";
        }
    }
}
?>

</body>
</html>
