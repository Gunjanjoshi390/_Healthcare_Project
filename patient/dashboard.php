<?php
session_start();
include '../db.php';

if (!isset($_SESSION['patient_id'])) {
    header("Location: ../login.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];

/* ================= PATIENT INFO ================= */
$pq = mysqli_query(
    $conn,
    "SELECT name, email, age, photo FROM patient WHERE patient_id='$patient_id'"
);
$patient = mysqli_fetch_assoc($pq);
?>
<!DOCTYPE html>
<html>
<head>
<title>Patient Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* ===== BASIC ===== */
body{
    margin:0;
    font-family: "Segoe UI", Arial, sans-serif;
    background:#f4f6f8;
}

/* ===== NAVBAR ===== */
.navbar{
    background:#0d6efd;
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.nav-left a{
    color:white;
    margin-right:22px;
    text-decoration:none;
    font-weight:600;
}

.nav-left a:hover{
    text-decoration:underline;
}

/* ===== USER MENU ===== */
.user-menu{
    color:white;
    cursor:pointer;
    position:relative;
    font-weight:600;
}

.user-menu img{
    width:36px;
    height:36px;
    border-radius:50%;
    vertical-align:middle;
    margin-right:8px;
    object-fit:cover;
}

.user-dropdown{
    display:none;
    position:absolute;
    right:0;
    top:45px;
    background:white;
    min-width:220px;
    box-shadow:0 6px 15px rgba(0,0,0,0.2);
    border-radius:6px;
    overflow:hidden;
    z-index:100;
}

.user-dropdown a{
    display:block;
    padding:12px;
    text-decoration:none;
    color:#333;
    border-bottom:1px solid #eee;
}

.user-dropdown a:hover{
    background:#f0f0f0;
}

.user-menu:hover .user-dropdown{
    display:block;
}

/* ===== PAGE ===== */
.container{
    padding:30px;
}

/* ===== MESSAGE ===== */
.msg{
    background:#d1e7dd;
    color:#0f5132;
    padding:12px;
    border-radius:6px;
    margin-bottom:18px;
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

th,td{
    border:1px solid #ddd;
    padding:12px;
    text-align:center;
}

th{
    background:#0d6efd;
    color:white;
}

button{
    padding:7px 14px;
    border:none;
    background:#0d6efd;
    color:white;
    cursor:pointer;
    border-radius:4px;
}

.cancel-btn{
    background:#dc3545;
}

/* ===== FOOTER ===== */
.footer{
    background:#eef2f7;
    border-top:1px solid #ddd;
    padding:18px;
    text-align:center;
    font-size:14px;
    color:#555;
    margin-top:50px;
}

.footer strong{
    color:#0d6efd;
}

.footer a{
    color:#0d6efd;
    text-decoration:none;
    margin:0 6px;
    font-weight:500;
}

.footer a:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<div class="navbar">
    <div class="nav-left">
        <a href="dashboard.php">Doctors</a>
        <a href="#appointments">My Appointments</a>
        <a href="#graph">Graph</a>
        <a href="../chatbot/chatbot.php">Chatbot</a>
        <a href="../map.php">Map</a>
    </div>

    <div class="user-menu">
        <img src="../uploads/patients/<?php echo $patient['photo'] ?: 'default.png'; ?>">
        <?php echo $patient['name']; ?>

        <div class="user-dropdown">
            <a><b><?php echo $patient['name']; ?></b></a>
            <a>Age: <?php echo $patient['age']; ?></a>
            <a><?php echo $patient['email']; ?></a>
            <a href="profile.php">Edit Profile</a>
            <a href="../logout.php" style="color:red;">Logout</a>
        </div>
    </div>
</div>

<div class="container">

<?php
if(isset($_SESSION['msg'])){
    echo "<div class='msg'>{$_SESSION['msg']}</div>";
    unset($_SESSION['msg']);
}
?>

<!-- ================= DOCTORS ================= -->
<h2>👨‍⚕️ Available Doctors</h2>

<table>
<tr>
    <th>Doctor</th>
    <th>Specialization</th>
    <th>Email</th>
    <th>Book</th>
</tr>

<?php
$dq = mysqli_query($conn,"SELECT * FROM doctor");
while($d = mysqli_fetch_assoc($dq)){
?>
<tr>
    <td><?php echo $d['name']; ?></td>
    <td><?php echo $d['specialization']; ?></td>
    <td><?php echo $d['email']; ?></td>
    <td>
        <form method="post" action="book_appointment.php">
            <input type="hidden" name="doctor_id" value="<?php echo $d['doctor_id']; ?>">
            <input type="date" name="date" required>
            <input type="text" name="time" placeholder="10:00 AM" required>
            <button name="book">Book</button>
        </form>
    </td>
</tr>
<?php } ?>
</table>

<br><br>

<!-- ================= GRAPH ================= -->
<h2 id="graph">📊 Appointment Graph</h2>
<canvas id="chart" style="max-width:600px"></canvas>

<?php
$g = mysqli_query($conn,"
SELECT doctor.name, COUNT(*) total
FROM appointment
JOIN doctor ON appointment.doctor_id = doctor.doctor_id
WHERE appointment.patient_id='$patient_id'
GROUP BY doctor.doctor_id
");

$names=[]; $counts=[];
while($r=mysqli_fetch_assoc($g)){
    $names[]=$r['name'];
    $counts[]=$r['total'];
}
?>

<script>
new Chart(document.getElementById('chart'),{
    type:'bar',
    data:{
        labels: <?php echo json_encode($names); ?>,
        datasets:[{
            data: <?php echo json_encode($counts); ?>,
            backgroundColor:'#0d6efd'
        }]
    }
});
</script>

<br><br>

<!-- ================= APPOINTMENTS ================= -->
<h2 id="appointments">📋 My Appointments</h2>

<table>
<tr>
    <th>Doctor</th>
    <th>Date</th>
    <th>Time</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
$q = mysqli_query($conn,"
SELECT appointment_id, doctor.name, date, time, status
FROM appointment
JOIN doctor ON appointment.doctor_id = doctor.doctor_id
WHERE patient_id='$patient_id'
");

while($a=mysqli_fetch_assoc($q)){
?>
<tr>
    <td><?php echo $a['name']; ?></td>
    <td><?php echo $a['date']; ?></td>
    <td><?php echo $a['time']; ?></td>
    <td><?php echo $a['status']; ?></td>
    <td>
        <?php if($a['status']=='Booked'){ ?>
            <form method="post" action="cancel_appointment.php">
                <input type="hidden" name="appointment_id" value="<?php echo $a['appointment_id']; ?>">
                <button class="cancel-btn">Cancel</button>
            </form>
        <?php } else { echo "---"; } ?>
    </td>
</tr>
<?php } ?>
</table>

</div>

<!-- ================= FOOTER ================= -->
<div class="footer">
    © <?php echo date("Y"); ?> 
    <strong>AI Healthcare Management System</strong><br>
    <br><br>
   
</div>

</body>
</html>
