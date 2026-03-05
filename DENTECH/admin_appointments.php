<?php
session_start();
include "php/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit();
}

// Fetch appointments with patient fullname
$query = "
SELECT a.*, p.fullname 
FROM appointments a
JOIN patients p ON a.user_id = p.id
ORDER BY appointment_date ASC
";
$q = mysqli_query($conn, $query);

if(!$q){
    die("Database query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Appointments</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: Arial, sans-serif;
}

body {
  background-color: #f4f9ff;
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

.topbar {
  display: none;
  background-color: #6aa0ff;
  color: white;
  padding: 15px;
  align-items: center;
}

.topbar .menu-btn {
  font-size: 24px;
  cursor: pointer;
  margin-right: 10px;
}

.sidebar {
  width: 220px;
  height: 100vh;
  position: fixed;
  background-color: #6aa0ff;
  color: white;
  padding: 20px;
  transition: left 0.3s ease;
}

.sidebar .brand {
  text-align: center;
  margin-bottom: 30px;
}

.sidebar .brand img {
  width: 50px;
  margin-bottom: 10px;
}

.sidebar ul.menu {
  list-style: none;
  padding: 0;
}

.sidebar ul.menu li {
  padding: 12px;
  border-radius: 8px;
  cursor: pointer;
  transition: background 0.3s;
  margin-bottom: 8px;
}

.sidebar ul.menu li a {
  color: white;
  text-decoration: none;
  display: block;
}

.sidebar ul.menu li:hover {
  background: rgba(255, 255, 255, 0.2);
}

.main-content {
  margin-left: 240px;
  padding: 30px;
}

table{
  width:100%;
  border-collapse: collapse;
  background:white;
}

th,td{
  padding:12px;
  border:1px solid #ddd;
}

th{
  background:#6aa0ff;
  color:white;
}

button{
  padding:6px 12px;
  border:none;
  border-radius:6px;
  cursor:pointer;
}

.schedule{ background:#28a745; color:white; }
.reject{ background:#dc3545; color:white; }
.done{ background:#007bff; color:white; }

@media (max-width: 768px) {
  .topbar {
    display: flex;
  }

  .sidebar {
    left: -240px;
    z-index: 1000;
  }

  .sidebar.active {
    left: 0;
  }

  .main-content {
    margin-left: 0;
    padding: 20px;
  }
}
</style>
</head>

<body>

<div class="topbar">
  <span class="menu-btn" onclick="toggleMenu()">☰</span>
  <strong>Admin Dashboard</strong>
</div>

<aside class="sidebar" id="sidebar">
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

<div class="main-content">
  <h2>Appointment Management</h2>

  <table>
    <tr>
      <th>Patient</th>
      <th>Date</th>
      <th>Time</th>
      <th>Status</th>
      <th>Service</th>
      <th>Action</th>
      
    </tr>

    <?php if(mysqli_num_rows($q) > 0): ?>
        <?php while($a = mysqli_fetch_assoc($q)): ?>
        <tr>
          <td><?= htmlspecialchars($a['fullname']) ?></td>
          <td><?= htmlspecialchars($a['appointment_date']) ?></td>
          <td><?= htmlspecialchars($a['appointment_time']) ?></td>
          <td><?= htmlspecialchars($a['status']) ?></td>
          <td><?= htmlspecialchars($a['appointment_service']) ?></td>
          <td>
            <?php if($a['status'] == "Pending"): ?>

    <a href="php/schedule.php?id=<?= $a['id'] ?>">
        <button class="schedule">Schedule</button>
    </a>

    <a href="php/reject.php?id=<?= $a['id'] ?>">
        <button class="reject">Reject</button>
    </a>

<?php elseif($a['status'] == "Scheduled"): ?>

    <a href="php/done.php?id=<?= $a['id'] ?>">
        <button style="background:#007bff; color:white;">Done</button>
    </a>

    <?php elseif($a['status'] == "Done"): ?>

<?php else: ?>

    &mdash;

<?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
          <td colspan="6" style="text-align:center;">No appointments found.</td>
        </tr>
    <?php endif; ?>
  </table>
</div>

<script>
function toggleMenu() {
  document.getElementById("sidebar").classList.toggle("active");
}
</script>

</body>
</html>
