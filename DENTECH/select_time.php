<?php
session_start();
include "php/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit();
}

$service = $_POST['appointment_service'] ?? '';
$date = $_POST['appointment_date'] ?? '';

if(empty($service) || empty($date)){
    die("Invalid access.");
}

// Get booked times
$stmt = mysqli_prepare($conn,
"SELECT appointment_time FROM appointments WHERE appointment_date = ?"
);
mysqli_stmt_bind_param($stmt,"s",$date);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$booked = [];
while($row = mysqli_fetch_assoc($result)){
    $booked[] = $row['appointment_time'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Select Time</title>
<style>
body { font-family: Arial; background: linear-gradient(to right,#2d92f8,#a2cdf8); display:flex; justify-content:center; align-items:center; height:100vh; }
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
.card { background:white; padding:40px; border-radius:15px; width:400px; }
h1 { text-align:center; margin-bottom:20px; }
select { width:100%; padding:12px; margin-bottom:15px; border-radius:8px; border:1px solid #ccc; }
button { width:100%; padding:12px; background:#6aa0ff; border:none; color:white; border-radius:8px; cursor:pointer; }
button:hover { background:#4f85e6; }
.info { font-size:14px; margin-bottom:10px; }
</style>
</head>
<body>

<div class="card">
<h1>Select Time</h1>

<div class="info">
<strong>Service:</strong> <?php echo $service; ?><br>
<strong>Date:</strong> <?php echo $date; ?>
</div>

<form action="php/save_appointment.php" method="POST">

<input type="hidden" name="appointment_service" value="<?php echo $service; ?>">
<input type="hidden" name="appointment_date" value="<?php echo $date; ?>">

<select name="appointment_time" required>
<option value="">-- Select Time --</option>

<?php
$times = [
"08:00 AM","09:00 AM","10:00 AM",
"11:00 AM","01:00 PM","02:00 PM",
"03:00 PM","04:00 PM","05:00 PM"
];

foreach($times as $t){
    if(in_array($t,$booked)){
        echo "<option value='$t' disabled>$t (Booked)</option>";
    } else {
        echo "<option value='$t'>$t</option>";
    }
}
?>

</select>

<button type="submit">Confirm Booking</button>
</form>
</div>

<script>
const serviceDurations = {
    "Extraction": 2,
    "Cleaning": 1,
    "Restoration": 2,
    "RootCanal": 3,
    "Whitening": 2,
    "Orthodontics": 1,
    "Prosthodontics": 1,
    "Fluoride": 1,
    "Xray": 1
};

const bookedSlots = <?php echo json_encode($booked); ?>;

function timeToHour(timeString) {
    let [time, mer] = timeString.split(" ");
    let [h, m] = time.split(':');
    h = parseInt(h);
    m = parseInt(m);

    if (mer === "PM" && h !== 12) h += 12;
    if (mer === "AM" && h === 12) h = 0;

    return h + m/60;
}

const select = document.querySelector('select[name="appointment_time"]');
const duration = serviceDurations["<?= $service ?>"] || 1;

Array.from(select.options).forEach(opt => {
    if(opt.value === "") return;

    let start = timeToHour(opt.value);
    let end = start + duration;

    bookedSlots.forEach(booked => {
        let bookedStart = timeToHour(booked);
        let bookedEnd = bookedStart + 1;

        if(start < bookedEnd && end > bookedStart){
            opt.disabled = true;
            opt.textContent += " (Unavailable)";
        }
    });
});
</script>


</body>
</html>