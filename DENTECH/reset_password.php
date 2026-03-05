<?php
include "db copy.php";

$token = $_GET['token'] ?? '';
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $password = $_POST['password'];

    // Check password length
    if (strlen($password) < 8) {
        $message = "<div class='error'>Password must be at least 8 characters.</div>";
    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // users table
        $sql = "SELECT * FROM users WHERE reset_token='$token'";
        $result = mysqli_query($conn, $sql);
        $table = "users";

        if (mysqli_num_rows($result) == 0) {
            // patients table
            $sql = "SELECT * FROM patients WHERE reset_token='$token'";
            $result = mysqli_query($conn, $sql);
            $table = "patients";
        }

        if (mysqli_num_rows($result) == 1) {

            mysqli_query($conn, "
                UPDATE $table 
                SET password='$hashed_password', reset_token=NULL 
                WHERE reset_token='$token'
            ");

            $message = "
                <div class='success'>
                    ✅ Password successfully reset!<br>
                    <a href='login.html'>Go to Login</a>
                </div>
            ";

        } else {
            $message = "<div class='error'>❌ Invalid or expired token.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DENTECH | Reset Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #2d92f8, #a2cdf8);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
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

        .hero {
            padding: 50px 5%;
            text-align: center;
            color: white;
            text-shadow: 0px 4px 4px rgba(0,0,0,0.4);
        }

        .title-large {
            font-size: clamp(40px, 8vw, 96px);
            font-family: "Gotham Black";
        }

        .title-small {
            margin-top: -20px;
            font-size: clamp(40px, 6vw, 70px);
            font-family: "Gotham Black";
        }

        .tooth {
            height: 2em;            
            vertical-align: middle; 
            margin-left: -15px;
            margin-right: -15px;
            padding: 0;
            display: inline-block;
        }

        .card {
            background: #fff;
            padding: 30px;
            width: 360px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .card h2 {
            text-align: center;
            color: #1e88e5;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #cfd8dc;
            font-size: 14px;
            margin-bottom: 15px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #1e88e5;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            background: #1565c0;
        }

        .success {
            background: #e3f2fd;
            color: #0d47a1;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .success a {
            color: #1e88e5;
            font-weight: bold;
            text-decoration: none;
        }

        .success a:hover {
            text-decoration: underline;
        }

        .error {
            background: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .back {
            text-align: center;
            margin-top: 15px;
        }

        .back a {
            font-size: 13px;
            color: #555;
            text-decoration: none;
        }

        .back a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<section class="hero">
    <h1 class="title-large">Manalili-Peña</h1>
    <h2 class="title-small">Dent<img src="images/v1_30.png" class="tooth">l Clinic</h2>
</section>

<div class="card">
    <h2>Reset Password</h2>

    <?= $message ?>

    <?php if (!$message || strpos($message, 'success') === false): ?>
    <form method="POST">
        <input type="password" name="password" required placeholder="New password (min 8 chars)">
        <button type="submit">Update Password</button>
    </form>
    <?php endif; ?>

    <div class="back">
        <a href="login.html">← Back to Login</a>
    </div>
</div>

</body>
</html>