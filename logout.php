<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    /* ===== DOCTOR LOGIN ===== */
    if ($role == "doctor") {

        $q = mysqli_query($conn, "SELECT * FROM doctor WHERE email='$email'");

        if ($row = mysqli_fetch_assoc($q)) {
            if ($row['password'] === $password) {
                $_SESSION['doctor_id'] = $row['doctor_id'];
                header("Location: doctor/dashboard.php");
                exit();
            }
        }
        $error = "Invalid Doctor Login";
    }

    /* ===== PATIENT LOGIN ===== */
    if ($role == "patient") {

        $q = mysqli_query($conn, "SELECT * FROM patient WHERE email='$email'");

        if ($row = mysqli_fetch_assoc($q)) {
            if ($row['password'] === $password) {
                $_SESSION['patient_id'] = $row['patient_id'];
                header("Location: patient/dashboard.php");
                exit();
            }
        }
        $error = "Invalid Patient Login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <h2>Healthcare Login</h2>

    <?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>

    <form method="post">
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>

        <select name="role">
            <option value="patient">Patient</option>
            <option value="doctor">Doctor</option>
        </select><br><br>

        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>
