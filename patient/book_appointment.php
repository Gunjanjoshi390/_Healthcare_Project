<?php
session_start();
include '../db.php';

if (!isset($_SESSION['patient_id'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['doctor_id'], $_POST['date'], $_POST['time'])) {

    $doctor_id  = $_POST['doctor_id'];
    $date       = $_POST['date'];
    $time       = $_POST['time'];
    $patient_id = $_SESSION['patient_id'];

    mysqli_query($conn, "
        INSERT INTO appointment (doctor_id, patient_id, date, time, status)
        VALUES ('$doctor_id', '$patient_id', '$date', '$time', 'Booked')
    ");

    $_SESSION['msg'] = "✅ Appointment booked successfully!";
}

header("Location: dashboard.php");
exit();
