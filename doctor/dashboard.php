<?php
session_start();
include '../db.php';

if (!isset($_SESSION['doctor_id'])) {
    header("Location: ../login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

/* 🔹 DOCTOR INFO */
$dq = mysqli_query($conn,
    "SELECT name,email,photo FROM doctor WHERE doctor_id='$doctor_id'");
$doctor = mysqli_fetch_assoc($dq);

/* 🔹 PIE CHART DATA */
$chartQuery = mysqli_query($conn, "
    SELECT status, COUNT(*) AS total
    FROM appointment
    WHERE doctor_id = '$doctor_id'
    GROUP BY status
");

$labels = [];
$values = [];
while ($row = mysqli_fetch_assoc($chartQuery)) {
    $labels[] = $row['status'];
    $values[] = $row['total'];
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Doctor Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* ===== BASIC ===== */
body{
    margin:0;
    font-family:"Segoe UI", Tahoma, Arial, sans-serif;
    background:#f4f6f8;
}

/* ===== NAVBAR ===== */
.navbar{
    background:#0d6efd;
    padding:25px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.nav-left a{
    color:white;
    margin-right:25px;
    text-decoration:none;
    font-weight:600;
}

/* ===== USER MENU ===== */
.user-menu{
    color:white;
    cursor:pointer;
    position:relative;
}

.user-menu img{
    width:35px;
    height:35px;
    border-radius:50%;
    vertical-align:middle;
    margin-right:6px;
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
    z-index:10;
}

.user-dropdown a{
    display:block;
    padding:12px;
    color:#333;
    text-decoration:none;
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

/* ===== CHART ===== */
.chart-box{
    max-width:400px;
    background:white;
    padding:20px;
    border-radius:8px;
    margin-bottom:30px;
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

.status-booked{color:green;font-weight:bold;}
.status-cancelled{color:red;font-weight:bold;}

button{
    padding:6px 14px;
    border:none;
    background:#dc3545;
    color:white;
    cursor:pointer;
    border-radius:4px;
}

/* ===== FOOTER ===== */
.footer{
    background:#eef2f7;
    border-top:1px solid #ddd;
    padding:20px;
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

<!-- ===== NAVBAR ===== -->
<div class="navbar">
    <div class="nav-left">
        <a href="dashboard.php">Appointments</a>
    </div>

    <div class="user-menu">
        <img src="../uploads/doctors/<?php echo $doctor['photo'] ?: 'default.png'; ?>">
        <?php echo $doctor['name']; ?>

        <div class="user-dropdown">
            <a><b><?php echo $doctor['name']; ?></b></a>
            <a><?php echo $doctor['email']; ?></a>
            <a href="profile.php">Edit Profile</a>
            <a href="../logout.php" style="color:red;">Logout</a>
        </div>
    </div>
</div>

<div class="container">

<h2>👨‍⚕ Doctor Dashboard</h2>

<!-- ===== PIE CHART ===== -->
<div class="chart-box">
    <h3>📊 Appointment Status</h3>
    <canvas id="statusChart"></canvas>
</div>

<!-- ===== APPOINTMENT TABLE ===== -->
<h3>📋 Appointment List</h3>

<table>
<tr>
    <th>Patient Name</th>
    <th>Date</th>
    <th>Time</th>
    <th>Status</th>
    <th>Cancelled By</th>
    <th>Action</th>
</tr>

<?php
$q = mysqli_query($conn, "
    SELECT 
        appointment.appointment_id,
        patient.name AS patient_name,
        appointment.date,
        appointment.time,
        appointment.status,
        appointment.cancelled_by
    FROM appointment
    JOIN patient ON appointment.patient_id = patient.patient_id
    WHERE appointment.doctor_id = '$doctor_id'
    ORDER BY appointment.date DESC
");

if (mysqli_num_rows($q) > 0) {
    while ($row = mysqli_fetch_assoc($q)) {
?>
<tr>
    <td><?php echo $row['patient_name']; ?></td>
    <td><?php echo $row['date']; ?></td>
    <td><?php echo $row['time']; ?></td>
    <td class="<?php echo $row['status']=='Booked' ? 'status-booked' : 'status-cancelled'; ?>">
        <?php echo $row['status']; ?>
    </td>
    <td>
        <?php echo ($row['status']=='Cancelled') ? ucfirst($row['cancelled_by']) : '-'; ?>
    </td>
    <td>
        <?php if ($row['status']=='Booked') { ?>
            <form method="post" action="cancel_appointment.php">
                <input type="hidden" name="appointment_id" value="<?php echo $row['appointment_id']; ?>">
                <button>Cancel</button>
            </form>
        <?php } else { echo "---"; } ?>
    </td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='6'>No appointments found</td></tr>";
}
?>
</table>

</div>

<!-- ===== FOOTER ===== -->
<div class="footer">
    © <?php echo date("Y"); ?>  
    <strong>AI Healthcare Management System</strong><br>
    <br>
   
</div>

<!-- ===== CHART SCRIPT ===== -->
<script>
new Chart(document.getElementById('statusChart'), {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            data: <?php echo json_encode($values); ?>,
            backgroundColor: ['#28a745', '#dc3545']
        }]
    },
    options: { responsive:true }
});
</script>

</body>
</html>
