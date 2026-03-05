<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "dentech_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if (!isset($_GET['id'])) {
    die("No patient selected.");
}

$patient_id = $_GET['id'];

// ================= SAVE NOTE =================
if (isset($_POST['save_note'])) {
    $appointment_id = $_POST['appointment_id'];
    $note = mysqli_real_escape_string($conn, $_POST['note']);

    mysqli_query($conn, "
        UPDATE appointments 
        SET note='$note' 
        WHERE id='$appointment_id'
    ");
}

// ================= GET PATIENT INFO =================
$patientQuery = mysqli_query($conn, "SELECT * FROM patients WHERE id='$patient_id'");
if (!$patientQuery) {
    die("Patient query failed: " . mysqli_error($conn));
}
$patient = mysqli_fetch_assoc($patientQuery);

if (!$patient) {
    die("Patient not found.");
}

// ================= GET APPROVED APPOINTMENT HISTORY =================
$historyQuery = mysqli_query($conn, "
    SELECT id, appointment_date, appointment_time, appointment_service, status, note
    FROM appointments
    WHERE user_id='$patient_id' AND status='Scheduled'
    ORDER BY appointment_date DESC
");

if (!$historyQuery) {
    die("Appointment history query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Patient History</title>
<style>
body {
    font-family: Arial;
    background:#f4f9ff;
    padding:40px;
}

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

.container {
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 6px 12px rgba(0,0,0,0.1);
}

h2 { margin-bottom:10px; }

table {
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th {
    background:#6aa0ff;
    color:white;
    padding:12px;
}

td {
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

textarea {
    width:100%;
    padding:8px;
    border-radius:6px;
    border:1px solid #ccc;
}

button {
    padding:6px 10px;
    background:#4da6ff;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

.note-box {
    background:#f0f7ff;
    padding:8px;
    border-radius:6px;
}

.back-btn {
    display:inline-block;
    margin-top:20px;
    padding:10px 15px;
    background:#4da6ff;
    color:white;
    text-decoration:none;
    border-radius:8px;
}
</style>
</head>
<body>

<div class="container">

    <h2>Patient Information</h2>
    <p><strong>Name:</strong> <?= htmlspecialchars($patient['fullname']); ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($patient['email']); ?></p>

    <h2 style="margin-top:30px;">Dental History</h2>

    <table>
        <tr>
            <th>Date</th>
            <th>Time</th>
            <th>Service</th>
            <th>Status</th>
            <th>Admin Note</th>
        </tr>

        <?php 
        if(mysqli_num_rows($historyQuery) > 0) {
            while($row = mysqli_fetch_assoc($historyQuery)) { 
        ?>
        <tr>
            <td><?= htmlspecialchars($row['appointment_date']); ?></td>
            <td><?= htmlspecialchars($row['appointment_time']); ?></td>
            <td><?= htmlspecialchars($row['appointment_service']); ?></td>
            <td><?= htmlspecialchars($row['status']); ?></td>
            <td>
                <!-- DISPLAY EXISTING NOTE -->
                <?php if($row['note']) { ?>
                    <div class="note-box"><?= htmlspecialchars($row['note']); ?></div>
                <?php } ?>

                <!-- ADMIN NOTE FORM -->
                <form method="POST" style="margin-top:8px;">
                    <input type="hidden" name="appointment_id" value="<?= $row['id']; ?>">
                    <textarea name="note" placeholder="Enter dental note..."><?= htmlspecialchars($row['note']); ?></textarea>
                    <button type="submit" name="save_note">Save</button>
                </form>
            </td>
        </tr>
        <?php 
            }
        } else { 
        ?>
        <tr>
            <td colspan="5">No scheduled appointments found.</td>
        </tr>
        <?php } ?>
    </table>

    <a href="admin.php" class="back-btn">⬅ Back to Dashboard</a>

</div>

</body>
</html>