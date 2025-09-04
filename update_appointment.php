<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM appointments WHERE id=$id");
    $appointment = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $appointment_date = $_POST['date'];
    $schedule_time = $_POST['time'];
   
    $trainer_id = $_POST['trainer'];

    $sql = "UPDATE appointments SET 
            name='$name', 
            email='$email', 
            appointment_date='$appointment_date', 
            schedule_time='$schedule_time',
         
            trainer_id='$trainer_id' 
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Appointment updated successfully!'); window.location.href='admin_appointments.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

$schedule_result = $conn->query("SELECT * FROM schedule");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Appointment</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="admin_trainers.css">
    <link rel="stylesheet" href="edit appointment.css">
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
body {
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
        <div class="container">
        <h1><span class="orange-text">FitZone</span> Fitness Center</h1>
        <img src="gym3.png" alt="FitZone Logo" id="hero-logo">
    </div>
          
         
        </div>
    </header>
<body>
    <h2>Edit Appointment</h2>
    <form action="" method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?= $appointment['name'] ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= $appointment['email'] ?>" required>

        <label>Appointment Date:</label>
        <input type="date" name="date" value="<?= $appointment['appointment_date'] ?>" required>

        <label>Schedule Time:</label>
        <select name="time" required>
            <option value="<?= $appointment['schedule_time'] ?>" selected><?= $appointment['schedule_time'] ?></option>
            <?php while ($row = $schedule_result->fetch_assoc()): ?>
                <option value="<?= $row['morning'] ?>"><?= $row['morning'] ?> (Morning)</option>
                <option value="<?= $row['afternoon'] ?>"><?= $row['afternoon'] ?> (Afternoon)</option>
                <option value="<?= $row['evening'] ?>"><?= $row['evening'] ?> (Evening)</option>
            <?php endwhile; ?>
        </select>

       

        <label>Trainer:</label>
        <select name="trainer" required>
            <option value="<?= $appointment['trainer_id'] ?>" selected><?= $appointment['trainer_id'] ?></option>
            <?php
            $result = $conn->query("SELECT * FROM trainers");
            while ($row = $result->fetch_assoc()) {
                echo "<option value='{$row['id']}'>{$row['name']}</option>";
            }
            ?>
        </select>

        <button type="submit">Update Appointment</button>
    </form>
</body>
</html>
