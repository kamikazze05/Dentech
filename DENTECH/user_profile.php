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

// Fetch user data
$sql = "SELECT * FROM patients WHERE id='$user_id' LIMIT 1";
$result = mysqli_query($conn, $sql);
if(!$result){
    die("Database error: " . mysqli_error($conn));
}
$user = mysqli_fetch_assoc($result);

// Check if in edit mode
$edit_mode = isset($_GET['edit']) ? true : false;

// Handle update
if(isset($_POST['update'])){
    $update = mysqli_prepare($conn,
        "UPDATE patients SET
        prev_dentist=?,
        last_visit=?,
        insurance=?,
        physician_name=?,
        physician_address=?,
        physician_special=?,
        physician_number=?,
        good_health=?,
        condition_details=?,
        serious_illness=?,
        hospitalized=?,
        medication=?,
        alcohol=?,
        tobacco=?,
        allergies=?,
        illnesses=?
        WHERE id=?"
    );

    mysqli_stmt_bind_param($update, "ssssssssssssssssi",
        $_POST['prev_dentist'],
        $_POST['last_visit'],
        $_POST['insurance'],
        $_POST['physician_name'],
        $_POST['physician_address'],
        $_POST['physician_special'],
        $_POST['physician_number'],
        $_POST['good_health'],
        $_POST['condition_details'],
        $_POST['serious_illness'],
        $_POST['hospitalized'],
        $_POST['medication'],
        $_POST['alcohol'],
        $_POST['tobacco'],
        $_POST['allergies'],
        $_POST['illnesses'],
        $user_id
    );

    mysqli_stmt_execute($update);
    header("Location: user_profile.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile - Manalili-Peña Dental Clinic</title>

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

/* Sidebar */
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
  margin-left: 280px;
  padding: 40px;
  min-height: 100vh;
}

h1 {
  color: #fff;
  margin-bottom: 30px;
}

.container {
  background:white;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

h3 {
  margin-top:25px;
  margin-bottom:10px;
  color:#1d45f4;
}

input, textarea {
  width:100%;
  padding:12px;
  margin-bottom:15px;
  font-size:16px;
  border-radius:8px;
  border:1px solid #ccc;
}

textarea {
  min-height:80px;
  resize:vertical;
}

input[readonly], textarea[readonly] {
  background:#f5f5f5;
  border:none;
  color:#333;
}

button {
  padding:12px 25px;
  font-size:16px;
  border:none;
  border-radius:8px;
  cursor:pointer;
}

.save {
  background:#28a745;
  color:white;
}

.cancel, .edit-btn {
  background:#ff6b6b;
  color:white;
  text-decoration:none;
  padding:12px 25px;
  border-radius:8px;
  margin-left:10px;
}

.success {
  background:#d4edda;
  color:#155724;
  padding:10px;
  margin-bottom:20px;
  border-radius:8px;
  text-align:center;
}

/* Hamburger for mobile */
.hamburger {
  display: none;
}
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

<!-- Hamburger -->
<div class="hamburger" onclick="document.querySelector('.sidebar').classList.toggle('active')">&#9776;</div>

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
    <a class="active" href="user_profile.php">Profile</a>
    <a class="booknow" href="book_now.php">Book Now</a>
    <a class="logout" href="php/logout.php">Logout</a>
  </nav>
</aside>

<main class="main-content">
  <header class="topbar">
    <h1>Welcome, <?php echo htmlspecialchars($user['fullname']); ?> 👋</h1>
  </header>

  <?php if(isset($_GET['success'])): ?>
    <div class="success">Profile Updated Successfully!</div>
  <?php endif; ?>

  <div class="container">
    <form method="POST">

      <h3>Dental History</h3>
      <p><strong>Previous Dentist:</strong> <input type="text" name="prev_dentist" value="<?= htmlspecialchars($user['prev_dentist']) ?>" placeholder="Previous Dentist" <?= $edit_mode ? '' : 'readonly' ?>>
      <p><strong>Last Visit:</strong> <input type="text" name="last_visit" value="<?= htmlspecialchars($user['last_visit']) ?>" placeholder="Last Visit" <?= $edit_mode ? '' : 'readonly' ?>>
      <p><strong>Insurance:</strong> <input type="text" name="insurance" value="<?= htmlspecialchars($user['insurance']) ?>" placeholder="Insurance" <?= $edit_mode ? '' : 'readonly' ?>>

      <h3>Medical History</h3>
      <p><strong>Physician:</strong> <input type="text" name="physician_name" value="<?= htmlspecialchars($user['physician_name']) ?>" placeholder="Physician Name" <?= $edit_mode ? '' : 'readonly' ?>>
      <p><strong>Clinic Address:</strong> <input type="text" name="physician_address" value="<?= htmlspecialchars($user['physician_address']) ?>" placeholder="Clinic Address" <?= $edit_mode ? '' : 'readonly' ?>>
      <p><strong>Specialty:</strong> <input type="text" name="physician_special" value="<?= htmlspecialchars($user['physician_special']) ?>" placeholder="Specialty" <?= $edit_mode ? '' : 'readonly' ?>>
      <p><strong>Contact Number:</strong> <input type="text" name="physician_number" value="<?= htmlspecialchars($user['physician_number']) ?>" placeholder="Contact Number" <?= $edit_mode ? '' : 'readonly' ?>>
      <p><strong>Good Health:</strong> <input type="text" name="good_health" value="<?= htmlspecialchars($user['good_health']) ?>" placeholder="Good Health" <?= $edit_mode ? '' : 'readonly' ?>>
      <textarea name="condition_details" placeholder="Condition Details" <?= $edit_mode ? '' : 'readonly' ?>><?= htmlspecialchars($user['condition_details']) ?></textarea>
      <p><strong>Serious Illness:</strong> <input type="text" name="serious_illness" value="<?= htmlspecialchars($user['serious_illness']) ?>" placeholder="Serious Illness" <?= $edit_mode ? '' : 'readonly' ?>>
      <p><strong>Hospitalized:</strong> <input type="text" name="hospitalized" value="<?= htmlspecialchars($user['hospitalized']) ?>" placeholder="Hospitalized" <?= $edit_mode ? '' : 'readonly' ?>>
      <p><strong>Medication:</strong> <input type="text" name="medication" value="<?= htmlspecialchars($user['medication']) ?>" placeholder="Medication" <?= $edit_mode ? '' : 'readonly' ?>>
      <p><strong>Alcohol:</strong> <input type="text" name="alcohol" value="<?= htmlspecialchars($user['alcohol']) ?>" placeholder="Alcohol" <?= $edit_mode ? '' : 'readonly' ?>>
      <p><strong>Tobacco:</strong> <input type="text" name="tobacco" value="<?= htmlspecialchars($user['tobacco']) ?>" placeholder="Tobacco" <?= $edit_mode ? '' : 'readonly' ?>>

      <h3>Allergies / Illnesses</h3>
      <textarea name="allergies" placeholder="Allergies" <?= $edit_mode ? '' : 'readonly' ?>><?= htmlspecialchars($user['allergies']) ?></textarea>
      <textarea name="illnesses" placeholder="Illnesses" <?= $edit_mode ? '' : 'readonly' ?>><?= htmlspecialchars($user['illnesses']) ?></textarea>

      <br><br>

      <?php if($edit_mode): ?>
        <button type="submit" name="update" class="save">Save Changes</button>
        <a href="user_profile.php" class="cancel">Cancel</a>
      <?php else: ?>
        <a href="user_profile.php?edit=1" class="edit-btn">Edit Profile</a>
      <?php endif; ?>

    </form>
  </div>

</main>

</body>
</html>