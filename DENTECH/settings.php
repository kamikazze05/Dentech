<?php
session_start();
include "php/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

/* UPDATE ADMIN INFO */
if(isset($_POST['update'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    if($password){
        mysqli_query($conn, "UPDATE users SET fullname='$name', password='$password' WHERE id='$user_id'");
    } else {
        mysqli_query($conn, "UPDATE users SET fullname='$name' WHERE id='$user_id'");
    }
    $msg = "Account updated successfully!";
}

/* GET CURRENT ADMIN INFO */
$result = mysqli_query($conn, "SELECT fullname FROM users WHERE id='$user_id'");
$admin = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Settings</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* GENERAL RESET */
* { box-sizing: border-box; margin:0; padding:0; font-family: Arial,sans-serif; }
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
/* TOPBAR */
.topbar { display: none; background-color: #6aa0ff; color: white; padding: 15px; align-items: center; }
.topbar .menu-btn { font-size: 24px; cursor: pointer; margin-right: 10px; }

/* SIDEBAR */
.sidebar { width: 220px; height: 100vh; position: fixed; background-color: #6aa0ff; color: white; padding: 20px; transition: left 0.3s ease; }
.sidebar .brand { text-align: center; margin-bottom: 30px; }
.sidebar .brand img { width: 50px; margin-bottom: 10px; }
.sidebar ul.menu { list-style: none; padding:0; }
.sidebar ul.menu li { padding:12px; border-radius:8px; margin-bottom:8px; }
.sidebar ul.menu li a { color:white; text-decoration:none; display:block; }
.sidebar ul.menu li:hover { background: rgba(255,255,255,0.2); }


/* MAIN CONTENT */
.main-content { margin-left: 240px; padding: 30px; }
.main-content h1 { font-size: 28px; margin-bottom: 20px; }
.logout { position: absolute; bottom: 20px; width: 180px; }
.logout a { color: white; text-decoration: none; display: block; padding: 10px; border-radius: 6px; background-color: #ff4d4d; text-align: center; }
.logout a:hover { background-color: #ff1a1a; }

/* FORM */
form { max-width: 400px; margin-top: 30px; background: white; padding: 20px; border-radius: 10px; box-shadow:0 4px 8px rgba(0,0,0,0.1);}
form input { width: 100%; padding: 10px; margin: 8px 0; border-radius:6px; border:1px solid #ccc; }
form button { background-color: #6aa0ff; color: white; padding: 10px 15px; border:none; border-radius:6px; cursor:pointer; margin-top:10px; }
form button:hover { background-color: #4d85ff; }
.msg { margin-top: 10px; color: green; }

/* RESPONSIVE */
@media(max-width:768px){
  .topbar { display:flex; }
  .sidebar { left:-240px; z-index:1000; }
  .sidebar.active { left:0; }
  .main-content { margin-left:0; padding:20px; }
}
</style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
  <span class="menu-btn" onclick="toggleMenu()">☰</span>
  <strong>Settings</strong>
</div>

<!-- SIDEBAR -->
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

<main class="main-content">


  <div class="logout" style="margin-top:50px;">
       <a href="php/logout.php">Logout</a>
  </div>
  


  <h1>Admin Settings</h1>

  <?php if(isset($msg)) echo "<div class='msg'>$msg</div>"; ?>

  <form method="POST">
    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($admin['fullname'] ?? '') ?>" required>

    <label>New Password (leave blank to keep current)</label>
    <input type="password" name="password">

    <button type="submit" name="update">Update Account</button>
  </form>
</main>

<script>
function toggleMenu() { document.getElementById("sidebar").classList.toggle("active"); }
</script>
</body>
</html>
