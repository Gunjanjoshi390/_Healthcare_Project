<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
<h2>Registration</h2>

<?php
// ✅ SUCCESS MESSAGE (ONLY ONCE)
if (isset($_SESSION['success'])) {
    echo "<p style='color:green;'>".$_SESSION['success']."</p>";
    unset($_SESSION['success']);
}

// ✅ FORM SUBMIT
if (isset($_POST['register'])) {

    $role = $_POST['role'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // ===== PATIENT REGISTER =====
    if ($role == "patient") {
        $age = $_POST['age'];

        mysqli_query($conn,
            "INSERT INTO patient (name,email,password,age)
             VALUES ('$name','$email','$password','$age')"
        );

        $_SESSION['success'] = "Patient registered successfully!";
        header("Location: register.php");
        exit();
    }

    // ===== DOCTOR REGISTER =====
    if ($role == "doctor") {
        $specialization = $_POST['specialization'];

        mysqli_query($conn,
            "INSERT INTO doctor (name,email,password,specialization)
             VALUES ('$name','$email','$password','$specialization')"
        );

        $_SESSION['success'] = "Doctor registered successfully!";
        header("Location: register.php");
        exit();
    }
}
?>

<form method="post">

    Role:
    <select name="role" id="role" onchange="toggleFields()" required>
        <option value="">Select</option>
        <option value="patient">Patient</option>
        <option value="doctor">Doctor</option>
    </select><br><br>

    Name:
    <input type="text" name="name" required><br><br>

    Email:
    <input type="email" name="email" required><br><br>

    Password:
    <input type="password" name="password" required><br><br>

    <!-- PATIENT -->
    <div id="patientBox" style="display:none;">
        Age:
        <input type="number" name="age"><br><br>
    </div>

    <!-- DOCTOR -->
    <div id="doctorBox" style="display:none;">
        Specialization:
        <input type="text" name="specialization"><br><br>
    </div>

    <button type="submit" name="register">Register</button>
</form>

<a href="login.php">Already have account? Login</a>
</div>
<script>
function toggleFields() {
    let role = document.getElementById("role").value;

    document.getElementById("patientBox").style.display =
        role === "patient" ? "block" : "none";

    document.getElementById("doctorBox").style.display =
        role === "doctor" ? "block" : "none";
}
</script>

</body>
</html>
