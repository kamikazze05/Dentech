<?php
session_start();
include "php/db.php";
if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Now</title>
<style>
    body { 
        font-family: Arial; 
        background: linear-gradient(to right,#2d92f8,#a2cdf8); 
        display:flex;
        justify-content:center; 
        align-items:center; 
        min-height:100vh;
        position: relative;
        overflow: hidden;
    }

    /* Subtle tooth pattern in background */
    body::before {
        content: "🦷";
        font-size: 200px;
        color: rgba(255,255,255,0.05);
        position: absolute;
        top: 20%;
        left: 10%;
        transform: rotate(-20deg);
        z-index: 0;
    }
    body::after {
        content: "🦷";
        font-size: 250px;
        color: rgba(255,255,255,0.05);
        position: absolute;
        bottom: 10%;
        right: 5%;
        transform: rotate(10deg);
        z-index: 0;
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

    .card { 
        background:white; 
        padding:40px; 
        border-radius:15px; 
        width:400px; 
        position: relative;
        z-index: 1;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        text-align: center;
    }

    h1 { 
        margin-bottom: 20px; 
    }

    .tooth-icon {
        font-size: 60px;
        color: #6aa0ff;
        margin-bottom: 20px;
    }

    input, select { 
        width:100%; 
        padding:12px; 
        margin-bottom:15px; 
        border-radius:8px; 
        border:1px solid #ccc; 
    }

    button { 
        width:100%; 
        padding:12px; 
        background:#6aa0ff; 
        border:none; 
        color:white; 
        border-radius:8px; 
        cursor:pointer; 
        font-weight: bold;
    }

    button:hover { 
        background:#4f85e6; 
    }

    .success { 
        color:green; 
        text-align:center; 
        margin-bottom:10px;
        font-weight:bold;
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

    @media (max-width: 768px) {
        .sidebar {
            left: -100%;
        }
        .sidebar.active {
            left: 0;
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
    <a href="user_record.php">Medical Records</a>
    <a href="user_profile.php">Profile</a>
    <a class="booknow" href="book_now.php">Book Now</a>
    <a class="logout" href="php/logout.php">Logout</a>
  </nav>
</aside>

<div class="card">
    <div class="tooth-icon">🦷</div>
    <h1>Book Appointment</h1>

    <?php if(isset($_GET['success'])): ?>
    <div class="success">Appointment successfully booked!</div>
    <?php endif; ?>

    <form action="select_time.php" method="POST">
        <label>Select Service</label>
        <select name="appointment_service" required>
            <option value="">-- Select Service --</option>
            <option value="Extraction">Extractions & Wisdom Tooth Extraction</option>
            <option value="Cleaning">Oral Prophylaxis (Cleaning)</option>
            <option value="Restoration">Restoration (Pasta)</option>
            <option value="RootCanal">Root Canal Treatment</option>
            <option value="Whitening">Teeth Whitening</option>
            <option value="Orthodontics">Orthodontic Treatment (Braces)</option>
            <option value="Prosthodontics">Dentures, Crowns, Veneers</option>
            <option value="Fluoride">Fluoride Application</option>
            <option value="Xray">Periapical Digital X-rays</option>
        </select>

        <label>Select Date</label>
        <input type="date" name="appointment_date" min="<?php echo date('Y-m-d'); ?>" required>

        <button type="submit">Next</button>
    </form>
</div>
</body>
</html>