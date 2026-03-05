<?php
// reject.php
session_start();
include "db.php"; // Make sure reject.php and db.php are in the same folder

// Check if id is provided
if(!isset($_GET['id'])){
    die("No ID received.");
}

// Sanitize the ID to prevent SQL injection
$id = intval($_GET['id']);

// Update appointment status to Declined
$sql = "UPDATE appointments SET status='Declined' WHERE id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

// Redirect back to admin page
header("Location: ../admin_appointments.php");
exit();
?>
