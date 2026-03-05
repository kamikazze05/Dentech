<?php
session_start();
include "php/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all appointments for the logged-in user
$q = mysqli_query($conn, "SELECT * FROM appointments WHERE user_id='$user_id' ORDER BY appointment_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Appointments</title>
<style>
/* Reset defaults */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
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

/* Sidebar styling */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100%;
    background: rgba(255, 255, 255, 0.85);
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
    transition: all 0.2s ease;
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
    background: #00ff1e;
    color: white;
}

/* Main content */
.main-content {
    margin-left: 280px; /* space for sidebar */
    padding: 40px;
    min-height: 100vh;
}

/* Heading */
h1 {
    margin-bottom: 20px;
    color: #fff;
}

/* Table styling */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: left;
}

th {
    background: #6aa0ff;
    color: white;
}

/* Status colors */
.status-scheduled { color: green; font-weight: bold; }
.status-declined { color: red; font-weight: bold; }
.status-pending { color: orange; font-weight: bold; }
.status-cancelled { color: gray; font-weight: bold; }

/* Buttons */
.btn-circle {
    display: inline-block;
    width: 32px;
    height: 32px;
    line-height: 32px;
    text-align: center;
    border-radius: 50%;
    color: white;
    text-decoration: none;
    font-weight: bold;
    margin-left: 10px;
    font-size: 16px;
    transition: all 0.2s ease;
}

.cancel-btn { background-color: #ff6b6b; }
.cancel-btn:hover { background-color: #e05555; }

.delete-btn { background-color: #555; }
.delete-btn:hover { background-color: #333; }

/* Responsive for mobile */
@media (max-width: 768px) {
    .sidebar {
        width: 200px;
        position: fixed;
        left: -220px;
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
        z-index: 1100;
        font-size: 28px;
        cursor: pointer;
        color: white;
    }
}
</style>
</head>
<body>

<!-- Hamburger for mobile -->
<div class="hamburger" onclick="document.querySelector('.sidebar').classList.toggle('active')">&#9776;</div>

<aside class="sidebar">
    <div class="logo-box">
        <img src="images/logo.png" alt="Clinic Logo">
        <h2>Manalili-Peña</h2>
        <p>Dental Clinic</p>
    </div>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="my_appointments.php" class="active">Appointments</a>
        <a href="user_record.php">Medical Records</a>
        <a href="user_profile.php">Profile</a>
        <a class="booknow" href="book_now.php">Book Now</a>
        <a class="logout" href="php/logout.php">Logout</a>
    </nav>
</aside>

<div class="main-content">
    <h1>My Appointments</h1>

    <table>
    <tr>
        <th>Date</th>
        <th>Time</th>
        <th>Service</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php if(mysqli_num_rows($q) > 0): ?>
        <?php while($a = mysqli_fetch_assoc($q)): ?>
            <tr>
                <td><?= htmlspecialchars($a['appointment_date']) ?></td>
                <td><?= htmlspecialchars($a['appointment_time']) ?></td>
                <td><?= htmlspecialchars($a['appointment_service']) ?></td>
                <td>
                    <?php 
                    $status = $a['status'];
                    if($status == "Scheduled") echo "<span class='status-scheduled'>$status</span>";
                    elseif($status == "Declined") echo "<span class='status-declined'>$status</span>";
                    elseif($status == "Cancelled") echo "<span class='status-cancelled'>$status</span>";
                    elseif($status == "Done") echo "<span class='status-done'>$status</span>";
                    else echo "<span class='status-pending'>$status</span>";
                    ?>
                </td>
                <td>
                    <?php
                    if($status == "Pending" || $status == "Scheduled" ) {
                        echo "<a class='btn-circle cancel-btn' href='php/cancel_booking.php?id={$a['id']}' onclick='return confirm(\"Are you sure you want to cancel this appointment?\");' title='Cancel Appointment'>&#10005;</a>";
                    }
                    ?>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="4" style="text-align:center;">No appointments found.</td>
        </tr>
    <?php endif; ?>
    </table>
</div>

</body>
</html>
