<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include "php/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM patients WHERE id='$user_id' LIMIT 1";
$result = mysqli_query($conn, $sql);

if(!$result){
    die("Database error: " . mysqli_error($conn));
}

$user = mysqli_fetch_assoc($result);

/* -----------------------------
   FETCH NEXT APPROVED APPOINTMENT
------------------------------ */
$appt_text = "No appointment scheduled";

$appt_sql = "SELECT appointment_date, appointment_time 
             FROM appointments 
             WHERE user_id='$user_id' 
             AND status='Scheduled' 
             AND appointment_date >= CURDATE()
             ORDER BY appointment_date ASC
             LIMIT 1";

$appt_result = mysqli_query($conn, $appt_sql);

if($appt_result && mysqli_num_rows($appt_result) > 0){
    $appt = mysqli_fetch_assoc($appt_result);
    $appt_text = date("F j, Y", strtotime($appt['appointment_date'])) . 
                 " at " . $appt['appointment_time'];
}

/* -----------------------------
   FETCH PAST APPOINTMENTS
------------------------------ */
$history_sql = "SELECT appointment_date, appointment_time, 
                       appointment_service, note
                FROM appointments
                WHERE user_id='$user_id' 
                AND note IS NOT NULL
                ORDER BY appointment_date DESC
                LIMIT 5";

$history_result = mysqli_query($conn, $history_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard</title>

<style>

/* RESET */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

/* BODY */
body {
  font-family: Arial, sans-serif;
  background: linear-gradient(to right, #2d92f8, #a2cdf8);
  min-height: 100vh;
  font-size: 18px;
  line-height: 1.8;
  position: relative;
  overflow-x: hidden;
}

/* TOOTH BACKGROUND WATERMARK */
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

/* Ensure content stays above background */
.sidebar,
.main-content {
  position: relative;
  z-index: 1;
}

/* SIDEBAR */
.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  width: 260px;
  height: 100%;
  background: rgba(255,255,255,0.95);
  padding: 30px 20px;
  display: flex;
  flex-direction: column;
  box-shadow: 2px 0 8px rgba(0,0,0,0.1);
  overflow-y: auto;
  transition: 0.3s;
}

.logo-box {
  text-align: center;
  margin-bottom: 40px;
}

.logo-box img {
  width: 80px;
}

.logo-box h2 {
  font-size: 18px;
  margin-top: 10px;
}

.logo-box p {
  font-size: 13px;
  color: #555;
}

/* NAVIGATION */
nav a {
  display: block;
  padding: 12px 15px;
  margin-bottom: 8px;
  border-radius: 10px;
  text-decoration: none;
  color: #333;
  font-weight: bold;
  transition: 0.2s;
}

nav a.active,
nav a:hover {
  background: #7faaff;
  color: white;
}

nav a.logout {
  margin-top: auto;
  background: #ff6b6b;
  color: white;
}

nav a.booknow {
  margin-top: 10px;
  background: #00e600;
  color: white;
}

/* MAIN CONTENT */
.main-content {
  margin-left: 280px;
  padding: 40px;
  min-height: 100vh;
}

.topbar h1 {
  color: #fff;
  margin-bottom: 30px;
}

/* CARDS */
.cards {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  margin-bottom: 40px;
}

.card {
  background: white;
  padding: 20px;
  border-radius: 12px;
  flex: 1 1 250px;
  cursor: pointer;
  transition: 0.2s;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* ACTIVITY */
.activity {
  background: white;
  padding: 20px;
  border-radius: 12px;
}

.activity h2 {
  margin-bottom: 10px;
}

/* TABLE */
.activity table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
}

.activity th,
.activity td {
  border: 1px solid #ddd;
  padding: 10px;
  text-align: center;
}

.activity th {
  background: #6aa0ff;
  color: white;
}

/* MOBILE */
.hamburger {
  display: none;
}

@media (max-width: 768px) {
  .sidebar {
    width: 220px;
    left: -230px;
  }

  .sidebar.active {
    left: 0;
  }

  .main-content {
    margin-left: 0;
    padding: 20px;
  }

  .hamburger {
    display: block;
    position: fixed;
    top: 15px;
    left: 15px;
    font-size: 28px;
    cursor: pointer;
    color: white;
    z-index: 1100;
  }
}

</style>
</head>

<body>

<div class="hamburger" onclick="document.querySelector('.sidebar').classList.toggle('active')">
&#9776;
</div>

<aside class="sidebar">
  <div class="logo-box">
    <img src="images/logo.png">
    <h2>Manalili-Peña</h2>
    <p>Dental Clinic</p>
  </div>

  <nav>
    <a class="active">Dashboard</a>
    <a href="my_appointments.php">Appointments</a>
    <a href="user_record.php">Medical Records</a>
    <a href="user_profile.php">Profile</a>
    <a class="booknow" href="book_now.php">Book Now</a>
    <a class="logout" href="php/logout.php">Logout</a>
  </nav>
</aside>

<main class="main-content">

<header class="topbar">
  <h1>Welcome, <?php echo htmlspecialchars($user['fullname']); ?> 👋</h1>
</header>

<section class="cards">
  <div class="card">
    <h3>Upcoming Appointment</h3>
    <p><?php echo htmlspecialchars($appt_text); ?></p>
  </div>

  <div class="card" onclick="window.location.href='user_record.php'">
    <h3>Dental Records</h3>
    <p>View your history</p>
  </div>
</section>

<section class="activity">
  <h2>Recent Activity</h2>

  <?php if(mysqli_num_rows($history_result) > 0): ?>
  <table>
    <tr>
      <th>Date</th>
      <th>Time</th>
      <th>Service</th>
      <th>Admin Note</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($history_result)): ?>
    <tr>
      <td><?= date("F j, Y", strtotime($row['appointment_date'])); ?></td>
      <td><?= $row['appointment_time']; ?></td>
      <td><?= htmlspecialchars($row['appointment_service']); ?></td>
      <td><?= htmlspecialchars($row['note']); ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <?php else: ?>
    <p>No recent notes available.</p>
  <?php endif; ?>

</section>

</main>

</body>
</html>