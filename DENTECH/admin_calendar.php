<?php
include "php/db.php";

$q=mysqli_query($conn,"
SELECT appointment_date,
COUNT(*) total
FROM appointments
GROUP BY appointment_date
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Calendar View</title>

<style>
body{
 font-family:Arial;
 background:#f4f9ff;
 padding:30px;
}



.calendar{
 display:grid;
 grid-template-columns:repeat(7,1fr);
 gap:10px;
}

.day{
 background:white;
 padding:20px;
 border-radius:10px;
 text-align:center;
 box-shadow:0 2px 6px rgba(0,0,0,.1);
}
</style>
</head>

<body>

<h2>Appointments Calendar</h2>

<div class="calendar">

<?php
while($d=mysqli_fetch_assoc($q)){
echo "
<div class='day'>
<b>{$d['appointment_date']}</b>
<br>
Bookings: {$d['total']}
</div>
";
}
?>

</div>

</body>
</html>
