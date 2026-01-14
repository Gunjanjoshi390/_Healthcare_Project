<?php
session_start();
include '../db.php';

if (!isset($_SESSION['patient_id'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['appointment_id'])) {

    $appointment_id = $_POST['appointment_id'];

    mysqli_query($conn, "
        UPDATE appointment
        SET status='Cancelled', cancelled_by='patient'
        WHERE appointment_id='$appointment_id'
    ");

    $_SESSION['msg'] = "❌ Appointment cancelled successfully!";
}

header("Location: dashboard.php");
exit();
