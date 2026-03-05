<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$service = $_POST['appointment_service'];
$date = $_POST['appointment_date'];
$time = $_POST['appointment_time'];

if($date < date("Y-m-d")){
    die("Invalid date selected.");
}

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO appointments 
    (user_id, appointment_service, appointment_date, appointment_time, status) 
    VALUES (?,?,?,?, 'Pending')"
);

mysqli_stmt_bind_param($stmt, "isss", $user_id, $service, $date, $time);
mysqli_stmt_execute($stmt);

header("Location: ../book_now.php?success=1");
exit();
?>
