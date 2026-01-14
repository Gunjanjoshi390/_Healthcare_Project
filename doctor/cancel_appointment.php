<?php
session_start();
include '../db.php';

if (!isset($_SESSION['doctor_id'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['appointment_id'])) {
    $appointment_id = $_POST['appointment_id'];

    mysqli_query($conn, "
        UPDATE appointment
        SET status='Cancelled',
            cancelled_by='doctor'
        WHERE appointment_id='$appointment_id'
    ");
}

header("Location: dashboard.php");
exit();
?>
