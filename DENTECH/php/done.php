<?php
session_start();
include "db.php";

if(!isset($_GET['id'])){
    die("No ID provided.");
}

$id = intval($_GET['id']);

$stmt = mysqli_prepare($conn, 
"UPDATE appointments SET status='Done' WHERE id=?");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: ../admin_appointments.php");
exit();
?>
