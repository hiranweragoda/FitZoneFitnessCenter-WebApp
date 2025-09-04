<?php
include 'db_connect.php';

// Handle Add Schedule
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_schedule'])) {
    $day = $_POST['day'];
    $morning = $_POST['morning'];
    $afternoon = $_POST['afternoon'];
    $evening = $_POST['evening'];

    $sql = "INSERT INTO schedule (day, morning, afternoon, evening) VALUES ('$day', '$morning', '$afternoon', '$evening')";
    $conn->query($sql);
}

// Handle Update Schedule
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_schedule'])) {
    $id = $_POST['id'];
    $day = $_POST['day'];
    $morning = $_POST['morning'];
    $afternoon = $_POST['afternoon'];
    $evening = $_POST['evening'];

    $sql = "UPDATE schedule SET day='$day', morning='$morning', afternoon='$afternoon', evening='$evening' WHERE id=$id";
    $conn->query($sql);
}

// Handle Delete Schedule
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM schedule WHERE id=$id");
}

// Fetch Schedule
$result = $conn->query("SELECT * FROM schedule");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Schedule</title>
   
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="edit_shedule.css" >
</head>
<style>


header, footer {
    width: 100%;
    background: rgba(255, 255, 255, 0.2); /* Semi-transparent white */
    backdrop-filter: blur(10px); /* Blur effect */
    -webkit-backdrop-filter: blur(10px); /* For Safari support */
    border-bottom: 1px solid rgba(255, 255, 255, 0.3); /* Subtle border */
    padding: 1rem 0;
    text-align: center;
    color: white;
    border-radius: 10px;
}
body{

background-image: url(new2.jpeg);
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-size: cover;
    background-size: 100% 100%;
    margin: 0;
    font-family: Arial, sans-serif;
    line-height: 1.6;
   
}
#hero-logo {
    position: absolute;
    top:30px;
    left: 20px; /* Moves the logo to the left */
    max-width: 120px; /* Adjust size as needed */
    height: auto;
}
.orange-text {
    color: orange;
}
</style>
<header>
        <div class="container">
        <h1><span class="orange-text">FitZone</span> Fitness Center</h1>
        <img src="gym3.png" alt="FitZone Logo" id="hero-logo">
          
         
        </div>
    </header>
<body>

<h2>Manage Gym Schedule</h2>

<form method="POST">
    <label>Day:</label>
    <input type="text" name="day" required>
    <label>Morning:</label>
    <input type="text" name="morning" required>
    <label>Afternoon:</label>
    <input type="text" name="afternoon" required>
    <label>Evening:</label>
    <input type="text" name="evening" required>
    <button type="submit" name="add_schedule">Add Schedule</button>
</form>