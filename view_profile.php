<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['email'];

$sql_user = "SELECT username, email FROM users WHERE email = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("s", $user_email);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows > 0) {
    $user = $result_user->fetch_assoc();
    $user_name = $user['username'];
} else {
    echo "User not found!";
    exit();
}

$sql_appointments = "SELECT * FROM appointments WHERE email = ?";
$stmt_appointments = $conn->prepare($sql_appointments);
$stmt_appointments->bind_param("s", $user_email);
$stmt_appointments->execute();
$result_appointments = $stmt_appointments->get_result();

$sql_membership = "SELECT * FROM membership_registrations WHERE email = ?";
$stmt_membership = $conn->prepare($sql_membership);
$stmt_membership->bind_param("s", $user_email);
$stmt_membership->execute();
$result_membership = $stmt_membership->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile Page</title>
    <link rel="stylesheet" href="home.css">
    <style>
        #hero-logo {
            position: absolute;
            top: 30px;
            left: 20px;
            max-width: 120px;
            height: auto;
        }
        .orange-text {
            color: orange;
        }
        header {
            width: 100%;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            padding: 1rem 0;
            text-align: center;
            color: white;
            border-radius: 10px;
        }
        .profile-container {
            width: 20%;
            margin: 2rem auto;
            padding: 2rem;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        h2, h3 {
            color: #333;
            font-family: 'Arial', sans-serif;
            font-size: 1.5rem;
        }
        p {
            color: #555;
            font-size: 1.1rem;
        }
        .appointment-details ul {
    list-style-type: none;
    padding-left: 0;
}

        ul li {
            background-color: #fff;
            margin: 1rem 0;
            padding: 1rem;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        ul li strong {
            color: #333;
        }
        .btn {
            padding: 6px 12px;
            margin-right: 8px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        .update-btn {
            background-color: #4CAF50;
            color: white;
        }
        .delete-btn {
            background-color: #f44336;
            color: white;
        }
        .btn-form {
            display: inline-block;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<header>
    <div class="container">
        <h1><span class="orange-text">FitZone</span> Fitness Center</h1>
        <img src="gym3.png" alt="FitZone Logo" id="hero-logo">
    </div>
</header>

<div class="profile-container">
    <h2>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h2>
    <p>Email: <?php echo htmlspecialchars($user_email); ?></p>

    <h3>Your Appointments</h3>
<?php if ($result_appointments->num_rows > 0): ?>
    <div class="appointment-details"> <!-- ✅ Add this div -->
        <ul>
        <?php while ($appointment = $result_appointments->fetch_assoc()): ?>
            <li>
                <strong>Date:</strong> <?php echo htmlspecialchars($appointment['appointment_date']); ?><br>
                <strong>Time:</strong> <?php echo htmlspecialchars($appointment['schedule_time']); ?><br>
                <strong>Trainer ID:</strong> <?php echo htmlspecialchars($appointment['trainer_id']); ?><br>

                <!-- Update button -->
                <form class="btn-form" action="user_update_appoitment.php" method="GET">
                    <input type="hidden" name="id" value="<?php echo $appointment['id']; ?>">
                    <button type="submit" class="btn update-btn">Update</button>
                </form>

                <!-- Delete button -->
                <form class="btn-form" action="user_delete_appointment.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this appointment?');">
                    <input type="hidden" name="id" value="<?php echo $appointment['id']; ?>">
                    <button type="submit" class="btn delete-btn">Delete</button>
                </form>
            </li>
        <?php endwhile; ?>
        </ul>
    </div> <!-- ✅ Close the div -->
<?php else: ?>
    <p>No appointments found.</p>
<?php endif; ?>


    <h3>Your Membership Plan</h3>
    <?php if ($result_membership->num_rows > 0): ?>
        <?php $membership = $result_membership->fetch_assoc(); ?>
        <p><strong>Plan Name:</strong> <?php echo htmlspecialchars($membership['plan_name']); ?></p>
    <?php else: ?>
        <p>No membership plan found.</p>
    <?php endif; ?>
</div>
</body>
</html>

<?php $conn->close();?>