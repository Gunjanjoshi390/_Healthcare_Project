<?php
include '../db.php';

$response = "";
$doctorList = "";

if (isset($_POST['message'])) {

    $msg = strtolower($_POST['message']);
    $specialization = "";

    /* 🤖 AI RULE ENGINE */
    if (strpos($msg, 'fever') !== false || strpos($msg, 'cold') !== false || strpos($msg, 'cough') !== false) {
        $specialization = "Physician";
    } elseif (strpos($msg, 'headache') !== false || strpos($msg, 'migraine') !== false) {
        $specialization = "Neurologist";
    } elseif (strpos($msg, 'stomach') !== false || strpos($msg, 'vomiting') !== false) {
        $specialization = "Gastroenterologist";
    } elseif (strpos($msg, 'skin') !== false || strpos($msg, 'rash') !== false) {
        $specialization = "Dermatologist";
    } else {
        $specialization = "Physician";
    }

    $response = "You should consult a <b>$specialization</b>.";

    /* 🏥 FETCH DOCTORS */
    $q = mysqli_query($conn, "
        SELECT doctor_id,name 
        FROM doctor 
        WHERE specialization='$specialization'
    ");

    if (mysqli_num_rows($q) > 0) {
        $doctorList = "<br><b>Available Doctors:</b><ul>";

        while ($row = mysqli_fetch_assoc($q)) {
            $doctorList .= "
            <li>
                {$row['name']}
                <a href='../patient/dashboard.php?doctor_id={$row['doctor_id']}'>
                    <button style='margin-left:10px'>Book Appointment</button>
                </a>
            </li>";
        }
        $doctorList .= "</ul>";
    } else {
        $doctorList = "<br>No doctors available.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title> Chatbot</title>
    
   
      <style>
        body {
            
            font-family: Arial, sans-serif;
            background: #efc4c4ff;
        }

        .chatbox {
            width: 520px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        input {
            width: 75%;
            padding: 8px;
        }

        button {
            padding: 8px 15px;
            cursor: pointer;
        }
    </style>

</head>

<body>

    <div class="chatbox">
        <h2>🤖 AI Health Chatbot</h2>

        <p><b>Bot:</b> Tell me your problem (fever, headache, skin issue)</p>

        <?php if (!empty($response)) { ?>
            <p><b>You:</b> <?= htmlspecialchars($_POST['message']) ?></p>
            <p><b>Bot:</b> <?= $response ?> <?= $doctorList ?></p>
        <?php } ?>

        <form method="post">
            <input type="text" name="message" required placeholder="Type your problem...">
            <button type="submit">Send</button>
        </form>

    </div>

</body>

</html>