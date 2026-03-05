<?php
session_start();
include "db.php"; // Make sure db.php connects to your database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 1. Get account info
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 2. Patient info
    $bdate = $_POST['bdate'] ?? '';
    $religion = $_POST['religion'] ?? '';
    $address = $_POST['address'] ?? '';
    $occupation = $_POST['occupation'] ?? '';
    $sex = $_POST['sex'] ?? '';
    $nickname = $_POST['nickname'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $insurance = $_POST['insurance'] ?? '';

    // 3. Dental history
    $prev_dentist = $_POST['prev_dentist'] ?? '';
    $last_visit = $_POST['last_visit'] ?? '';

    // 4. Medical history
    $physician_name = $_POST['physician_name'] ?? '';
    $physician_address = $_POST['physician_address'] ?? '';
    $physician_special = $_POST['physician_special'] ?? '';
    $physician_number = $_POST['physician_number'] ?? '';
    $good_health = $_POST['good_health'] ?? '';
    $condition_details = $_POST['condition_details'] ?? '';
    $serious_illness = $_POST['serious_illness'] ?? '';
    $serious_illness_details = $_POST['serious_illness_details'] ?? '';
    $hospitalized = $_POST['hospitalized'] ?? '';
    $hospitalized_details = $_POST['hospitalized_details'] ?? '';
    $medication = $_POST['medication'] ?? '';
    $medication_details = $_POST['medication_details'] ?? '';
    $alcohol = $_POST['alcohol'] ?? '';
    $tobacco = $_POST['tobacco'] ?? '';

    // 5. Checkboxes (arrays to comma-separated string)
    $allergies = isset($_POST['allergies']) ? implode(',', $_POST['allergies']) : '';
    $illnesses = isset($_POST['illnesses']) ? implode(',', $_POST['illnesses']) : '';

    // 6. Insert into database safely
    $sql = "INSERT INTO patients (
        fullname, email, password, bdate, religion, address, occupation, sex, nickname, mobile, insurance,
        prev_dentist, last_visit, physician_name, physician_address, physician_special, physician_number,
        good_health, condition_details, serious_illness, serious_illness_details,
        hospitalized, hospitalized_details, medication, medication_details, alcohol, tobacco,
        allergies, illnesses
    ) VALUES (
        '$fullname', '$email', '$password', '$bdate', '$religion', '$address', '$occupation', '$sex', '$nickname', '$mobile', '$insurance',
        '$prev_dentist', '$last_visit', '$physician_name', '$physician_address', '$physician_special', '$physician_number',
        '$good_health', '$condition_details', '$serious_illness', '$serious_illness_details',
        '$hospitalized', '$hospitalized_details', '$medication', '$medication_details', '$alcohol', '$tobacco',
        '$allergies', '$illnesses'
    )";

    if (mysqli_query($conn, $sql)) {
        // Redirect after successful registration
        header("Location: /dentech/login.html");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
