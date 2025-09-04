<?php
include 'db_connect.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM appointments WHERE id=$id");
    echo "<script>alert('Appointment deleted successfully!'); window.location.href='admin_appointments.php';</script>";
}

$result = $conn->query("SELECT a.id, a.name, a.email, a.appointment_date, a.schedule_time, t.name AS trainer 
                        FROM appointments a 
                        JOIN trainers t ON a.trainer_id = t.id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Manage Appointments</title>
    <link rel="stylesheet" href="admin_appointment.css" />
    <link rel="stylesheet" href="admin_trainers.css">
</head>
<header>
    <div class="container">
        <h1><span class="orange-text">FitZone</span> Fitness Center</h1>
        <img src="gym3.png" alt="FitZone Logo" id="hero-logo">
    </div>
</header>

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
    top:20px;
    left: 20px; /* Moves the logo to the left */
    max-width: 120px; /* Adjust size as needed */
    height: auto;
}
.orange-text {
    color: orange;
}
</style>

<body>
    <h2>Appointment Management</h2>
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Date</th>
            <th>Time</th>
            <th>Trainer</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['appointment_date'] ?></td>
            <td><?= $row['schedule_time'] ?></td>
            <td><?= $row['trainer'] ?></td>
            <td>
                <a href="update_appointment.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="admin_appointments.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
