<?php
session_start();
include "php/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = mysqli_prepare(
    $conn,
    "SELECT 
        prev_dentist, last_visit, insurance,
        physician_name, physician_address, physician_special, physician_number,
        good_health, condition_details, serious_illness, hospitalized, medication,
        alcohol, tobacco,
        allergies, illnesses
     FROM patients
     WHERE id = ?"
);

mysqli_stmt_bind_param($query, "i", $user_id);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$patient = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Health Records</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* RESET */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: Arial, sans-serif;
  background: linear-gradient(to right, #2d92f8, #a2cdf8);
  min-height: 100vh;
  font-size: 18px;      /* 🔥 bigger text */
  line-height: 2;       /* 🔥 double spacing */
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
  z-index: 1000;
  transition: all 0.3s ease;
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

nav a.booknow {
  margin-top: 10px;
  background: #00ff1e;
  color: white;
}

nav a.logout {
  margin-top: auto;
  background: #ff6b6b;
  color: white;
}

/* HAMBURGER */
.hamburger {
  display: none;
  cursor: pointer;
  font-size: 28px;
  color: white;
  position: fixed;
  top: 15px;
  left: 15px;
  z-index: 1100;
}

/* MAIN CONTENT */
.main-content {
  margin-left: 280px;
  padding: 40px;
  min-height: 100vh;
}

/* CONTAINER */
.container {
  max-width: 1200px;
  margin: 0 auto;
}

/* TITLE */
.container h1 {
  text-align: center;
  color: white;
  margin-bottom: 30px;
}

/* CARDS */
.card {
  background: white;
  padding: 25px 30px;
  margin-bottom: 20px;
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.card h2 {
  margin-bottom: 15px;
  color: #1d45f4;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .sidebar {
    width: 200px;
    left: -220px;
  }

  .sidebar.active {
    left: 0;
  }

  .main-content {
    margin-left: 0;
    padding: 20px;
  }

  .container {
    margin-left: 0;
    padding: 0;
  }

  .hamburger {
    display: block;
  }
}

</style>
</head>
<body>

<!-- HAMBURGER -->
<div class="hamburger" onclick="document.querySelector('.sidebar').classList.toggle('active')">
☰
</div>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="logo-box">
    <img src="images/logo.png" alt="Clinic Logo">
    <h2>Manalili-Peña</h2>
    <p>Dental Clinic</p>
  </div>

  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="my_appointments.php">Appointments</a>
    <a class="active" href="user_record.php">Medical Records</a>
    <a href="user_profile.php">Profile</a>
    <a class="booknow" href="book_now.php">Book Now</a>
    <a class="logout" href="php/logout.php">Logout</a>
  </nav>
</aside>

<div class="main-content">
  <div class="container">

    <h1>My Health Records</h1>

    <div class="card">
      <h2>Dental History</h2>
      <p><strong>Previous Dentist:</strong> <?= htmlspecialchars($patient['prev_dentist']) ?></p>
      <p><strong>Last Visit:</strong> <?= htmlspecialchars($patient['last_visit']) ?></p>
      <p><strong>Insurance:</strong> <?= htmlspecialchars($patient['insurance']) ?></p>
    </div>

    <div class="card">
      <h2>Medical History</h2>
      <p><strong>Physician:</strong> <?= htmlspecialchars($patient['physician_name']) ?></p>
      <p><strong>Clinic Address:</strong> <?= htmlspecialchars($patient['physician_address']) ?></p>
      <p><strong>Specialty:</strong> <?= htmlspecialchars($patient['physician_special']) ?></p>
      <p><strong>Contact:</strong> <?= htmlspecialchars($patient['physician_number']) ?></p>
      <p><strong>Good Health:</strong> <?= htmlspecialchars($patient['good_health']) ?></p>
      <p><strong>Condition:</strong> <?= htmlspecialchars($patient['condition_details']) ?></p>
      <p><strong>Serious Illness:</strong> <?= htmlspecialchars($patient['serious_illness']) ?></p>
      <p><strong>Hospitalized:</strong> <?= htmlspecialchars($patient['hospitalized']) ?></p>
      <p><strong>Medication:</strong> <?= htmlspecialchars($patient['medication']) ?></p>
      <p><strong>Alcohol:</strong> <?= htmlspecialchars($patient['alcohol']) ?></p>
      <p><strong>Tobacco:</strong> <?= htmlspecialchars($patient['tobacco']) ?></p>
    </div>

    <div class="card">
      <h2>Allergies / Illnesses</h2>
      <p><strong>Allergies:</strong> <?= htmlspecialchars($patient['allergies']) ?></p>
      <p><strong>Illnesses:</strong> <?= htmlspecialchars($patient['illnesses']) ?></p>
    </div>

  </div>
</div>

</body>
</html>