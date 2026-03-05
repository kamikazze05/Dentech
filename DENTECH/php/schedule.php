<?php
// schedule.php
session_start();
include "db.php"; // Correct path because schedule.php is in the same folder as db.php

// Check if id is provided
if(!isset($_GET['id'])){
    die("No ID received.");
}

// Sanitize the ID
$id = intval($_GET['id']);

// Update appointment status to Scheduled
$sql = "UPDATE appointments SET status='Scheduled' WHERE id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: ../admin_appointments.php"); // redirect back to admin page
exit();
?>
