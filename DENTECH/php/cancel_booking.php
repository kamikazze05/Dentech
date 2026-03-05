<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.html");
    exit();
}

if(!isset($_GET['id'])){
    die("No appointment ID received.");
}

$user_id = $_SESSION['user_id'];
$appointment_id = intval($_GET['id']);

// Update the appointment to Cancelled
$sql = "UPDATE appointments SET status='Cancelled' WHERE id=? AND user_id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $appointment_id, $user_id);
mysqli_stmt_execute($stmt);

header("Location: ../my_appointments.php");
exit();
?>
