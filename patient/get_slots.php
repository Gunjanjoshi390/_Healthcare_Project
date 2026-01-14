<?php
include '../db.php';

$doctor_id = $_GET['doctor_id'];

$q = mysqli_query($conn,"
SELECT date,time FROM appointment
WHERE doctor_id='$doctor_id'
AND status='Booked'
");

echo "<b>Booked Slots:</b><br>";

if(mysqli_num_rows($q)>0){
    while($row=mysqli_fetch_assoc($q)){
        echo $row['date']." at ".$row['time']."<br>";
    }
}else{
    echo "No booked slots.";
}
