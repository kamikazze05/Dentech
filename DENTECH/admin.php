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

$user_id = $_SESSION['user_id'];

// ================= TOTAL PATIENTS =================
$result1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM patients");
$totalPatients = mysqli_fetch_assoc($result1)['total'];

// ================= TOTAL SCHEDULE =================
$result2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments");
$totalSchedule = mysqli_fetch_assoc($result2)['total'];

// ================= APPOINTMENTS TODAY =================
$today = date("Y-m-d");
$result3 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE appointment_date='$today'");
$appointmentsToday = mysqli_fetch_assoc($result3)['total'];

// ================= PENDING REQUESTS =================
$result4 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE status='Pending'");
$totalPending = mysqli_fetch_assoc($result4)['total'];

// ================= CANCELLED APPOINTMENTS =================
$result6 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE status='Cancelled'");
$totalCancelled = mysqli_fetch_assoc($result6)['total'];

// ================= SCHEDULE LIST WITH PATIENT NAME =================
// Only scheduled appointments (exclude cancelled/declined)
$scheduleList = mysqli_query($conn, "
    SELECT 
        a.appointment_date, 
        a.appointment_time, 
        a.status,
        a.appointment_service,
        p.id AS patient_id,
        p.fullname
    FROM appointments a
    JOIN patients p ON a.user_id = p.id
    WHERE a.status='Scheduled'
    ORDER BY a.appointment_date ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial; }
body { background-color: #f4f9ff; }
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

.topbar { display: none; background:#6aa0ff; color:white; padding:15px; align-items:center; }
.topbar .menu-btn { font-size:24px; cursor:pointer; margin-right:10px; }

.sidebar {
  width:220px; height:100vh; position:fixed;
  background:#6aa0ff; color:white; padding:20px;
  transition:left 0.3s ease;
}

.sidebar .brand { text-align:center; margin-bottom:30px; }
.sidebar .brand img { width:50px; margin-bottom:10px; }

.sidebar ul { list-style:none; }
.sidebar ul li { padding:12px; border-radius:8px; margin-bottom:8px; }
.sidebar ul li a { color:white; text-decoration:none; display:block; }
.sidebar ul li:hover { background:rgba(255,255,255,0.2); }

.main-content { margin-left:240px; padding:30px; }

.cards {
  display:flex;
  flex-wrap:wrap;
  gap:20px;
  margin-top:30px;
}

.card {
  background:#4da6ff;
  color:white;
  padding:25px;
  width:250px;
  border-radius:14px;
  text-align:center;
  box-shadow:0 6px 12px rgba(0,0,0,0.2);
}

.card h2 { margin-bottom:10px; }
.card h1 { font-size:40px; }

.table-container {
  margin-top:50px;
  overflow-x:auto;
}

table {
  width:100%;
  border-collapse:collapse;
  background:white;
  border-radius:10px;
  overflow:hidden;
}

th {
  background:#6aa0ff;
  color:white;
  padding:12px;
}

td {
  padding:10px;
  text-align:center;
  border-bottom:1px solid #ddd;
}

.status-scheduled { color:green; font-weight:bold; }

@media (max-width:768px) {
  .topbar { display:flex; }
  .sidebar { left:-240px; z-index:1000; }
  .sidebar.active { left:0; }
  .main-content { margin-left:0; text-align:center; }
  .cards { justify-content:center; }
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

  <ul>
    <li><a href="admin.php">Dashboard</a></li>
    <li><a href="admin_appointments.php">Appointments</a></li>
    <li><a href="patients.php">Patients</a></li>
    <li><a href="settings.php">Settings</a></li>
  </ul>
</aside>

<main class="main-content">
  <header>
    <h1>Dashboard Overview</h1>
    <p>Manalili-Peña Dental Clinic</p>
  </header>

  <div class="cards">
    <div class="card">
      <h2>Total Patients</h2>
      <h1><?= $totalPatients ?></h1>
    </div>

    <div class="card">
      <h2>Total Schedule</h2>
      <h1><?= $totalSchedule ?></h1>
    </div>

    <div class="card">
      <h2>Appointments Today</h2>
      <h1><?= $appointmentsToday ?></h1>
    </div>

    <div class="card">
      <h2>Pending Requests</h2>
      <h1><?= $totalPending ?></h1>
    </div>

    <div class="card">
      <h2>Cancelled</h2>
      <h1><?= $totalCancelled ?></h1>
    </div>
  </div>

  <!-- ================= SCHEDULE TABLE ================= -->
  <div class="table-container">
    <h2>Scheduled Appointments</h2>

    <table>
      <tr>
        <th>Patient Name</th>
        <th>Service</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
      </tr>

      <?php while($row = mysqli_fetch_assoc($scheduleList)) { ?>
      <tr>
        <td>
          <a href="patient_history.php?id=<?= $row['patient_id']; ?>" style="color:#4da6ff; font-weight:bold; text-decoration:none;">
              <?= htmlspecialchars($row['fullname']); ?>
          </a>
        </td>
        <td><?= htmlspecialchars($row['appointment_service']); ?></td>
        <td><?= htmlspecialchars($row['appointment_date']); ?></td>
        <td><?= htmlspecialchars($row['appointment_time']); ?></td>
        <td><span class='status-scheduled'><?= htmlspecialchars($row['status']); ?></span></td>
      </tr>
      <?php } ?>
    </table>
  </div>

</main>

<script>
function toggleMenu() {
  document.getElementById("sidebar").classList.toggle("active");
}
</script>

</body>
</html>