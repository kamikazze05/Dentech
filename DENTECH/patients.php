<?php
session_start();
include "php/db.php"; 


if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}


$patientsQuery = mysqli_query($conn, "SELECT * FROM patients ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patients List</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

* { box-sizing: border-box; margin:0; padding:0; font-family: Arial, sans-serif; }
body { background-color: #f4f9ff; }
body::before {
  content: "";
  position: fixed;
  top: 50%;
  left: 60%;
  transform: translate(-50%, -50%);
  width: 1000px;
  height: 1000px;
  background: url('images/tooth.png') no-repeat center;
  background-size: contain;
  opacity: 0.17;
  z-index: 0;
  pointer-events: none;
}

.sidebar {
    width: 220px;
    height: 100vh;
    position: fixed;
    background-color: #6aa0ff;
    color: white;
    padding: 20px;
}
.sidebar .brand { text-align: center; margin-bottom: 30px; }
.sidebar .brand img { width:50px; margin-bottom:10px; }
.sidebar ul.menu { list-style:none; padding:0; }
.sidebar ul.menu li { padding:12px; border-radius:8px; margin-bottom:8px; }
.sidebar ul.menu li a { color:white; text-decoration:none; display:block; }
.sidebar ul.menu li:hover { background: rgba(255,255,255,0.2); }



.main-content { margin-left:240px; padding:30px; }
.main-content h1 { font-size:28px; margin-bottom:20px; }


table { width:100%; border-collapse: collapse; margin-top:20px; background-color:white; border-radius:8px; overflow:hidden; }
table th, table td { padding:12px; border:1px solid #ccc; text-align:left; vertical-align: top; }
table th { background-color:#6aa0ff; color:white; }
table tr:nth-child(even) { background-color:#f2f2f2; }


@media(max-width: 768px){
    table, thead, tbody, th, td, tr { display:block; }
    thead tr { display:none; }
    td { position: relative; padding-left:50%; border:none; border-bottom:1px solid #ccc; margin-bottom:15px; }
    td:before { position:absolute; top:12px; left:12px; width:45%; white-space:nowrap; font-weight:bold; content: attr(data-label); }
}
</style>
</head>
<body>


<aside class="sidebar">
    <div class="brand">
        <img src="images/logo.png" alt="Logo">
        <div><strong>Admin Panel</strong></div>
    </div>

    <ul class="menu">
        <li><a href="admin.php">Dashboard</a></li>
        <li><a href="admin_appointments.php">Appointments</a></li>
        <li><a href="patients.php">Patients</a></li>
        <li><a href="settings.php">Settings</a></li>
    </ul>
</aside>


<main class="main-content">
<h1>Patients List</h1>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Sex</th>
            <th>Age / Birthdate</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Dental History</th>
            <th>Medical History</th>
            <th>Allergies / Illnesses</th>
        </tr>
    </thead>
    <tbody>
        <?php while($p = mysqli_fetch_assoc($patientsQuery)): ?>
            <tr>
                <td data-label="Name"><?= htmlspecialchars($p['fullname']) ?></td>
                <td data-label="Sex"><?= htmlspecialchars($p['sex']) ?></td>
                <td data-label="Age / Birthdate"><?= htmlspecialchars($p['bdate']) ?></td>
                <td data-label="Contact">
                    <?= htmlspecialchars($p['mobile']) ?><br>
                    <?= htmlspecialchars($p['address']) ?>
                </td>
                <td data-label="Email"><?= htmlspecialchars($p['email']) ?></td>
                <td data-label="Dental History">
                    Previous Dentist: <?= htmlspecialchars($p['prev_dentist']) ?><br>
                    Last Visit: <?= htmlspecialchars($p['last_visit']) ?><br>
                    Insurance: <?= htmlspecialchars($p['insurance']) ?>
                </td>
                <td data-label="Medical History">
                    Physician: <?= htmlspecialchars($p['physician_name']) ?><br>
                    Office: <?= htmlspecialchars($p['physician_address']) ?><br>
                    Special: <?= htmlspecialchars($p['physician_special']) ?><br>
                    Number: <?= htmlspecialchars($p['physician_number']) ?><br>
                    Good Health: <?= htmlspecialchars($p['good_health']) ?><br>
                    Condition: <?= htmlspecialchars($p['condition_details']) ?><br>
                    Serious Illness: <?= htmlspecialchars($p['serious_illness']) ?><br>
                    Details: <?= htmlspecialchars($p['serious_illness_details']) ?><br>
                    Hospitalized: <?= htmlspecialchars($p['hospitalized']) ?><br>
                    Hospital Details: <?= htmlspecialchars($p['hospitalized_details']) ?><br>
                    Medication: <?= htmlspecialchars($p['medication']) ?><br>
                    Medication Details: <?= htmlspecialchars($p['medication_details']) ?><br>
                    Alcohol: <?= htmlspecialchars($p['alcohol']) ?><br>
                    Tobacco: <?= htmlspecialchars($p['tobacco']) ?>
                </td>
                <td data-label="Allergies / Illnesses">
                    Allergies: <?= htmlspecialchars($p['allergies']) ?><br>
                    Illnesses: <?= htmlspecialchars($p['illnesses']) ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</main>

</body>
</html>
