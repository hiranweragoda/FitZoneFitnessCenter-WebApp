<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "fitzone");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch Trainers
$trainers = $conn->query("SELECT name, price FROM trainers");

// Fetch Membership Plans
$memberships = $conn->query("SELECT plan_name, price FROM memberships");

// Fetch Schedules
$schedules = $conn->query("SELECT DISTINCT day FROM schedule");

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $date = $_POST['date'];
    $schedule = $_POST['schedule'];
    $time = $_POST['time'];
    $membership = $_POST['membership'];
    $trainer = $_POST['trainer'];

    // Validate if all fields are filled
    if (empty($name) || empty($email) || empty($date) || empty($schedule) || empty($time) || empty($membership) || empty($trainer)) {
        echo "All fields are required!";
        exit();
    }

    // Prepare SQL query to insert appointment data into the database
    $stmt = $conn->prepare("INSERT INTO appointments (name, email, date, schedule, time, membership, trainer) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $email, $date, $schedule, $time, $membership, $trainer);

    // Execute the query
    if ($stmt->execute()) {
        echo "Your appointment has been successfully scheduled!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FitZone Appointment</title>
    <link rel="stylesheet" href="appointment.css">
    <script>
        function updateTimeSlots() {
    let scheduleInput = document.getElementById('schedule').value;
    let timeSelect = document.getElementById('time');

    // Clear previous options
    timeSelect.innerHTML = '<option value="">--Select Time--</option>';

    if (!scheduleInput) return;

    // Fetch available time slots from get_schedule.php
    fetch(`get_schedule.php?schedule=${scheduleInput}`)
        .then(response => response.json())
        .then(timeSlots => {
            timeSlots.forEach(timeSlot => {
                let option = document.createElement('option');
                option.value = timeSlot.trim();
                option.textContent = timeSlot.trim();
                timeSelect.appendChild(option);
            });
        })
        .catch(error => console.error("Error fetching schedule:", error));
}

    </script>
</head>
<body>
<header>
    <h1>FitZone Fitness Center</h1>
</header>

<section id="appointment">
    <h2>Schedule an Appointment</h2>
    <form action="appointment_new.php" method="POST">
        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="date">Appointment Date:</label>
        <input type="date" id="date" name="date" required>

        <label for="schedule">Select Schedule:</label>
<select id="schedule" name="schedule" onchange="updateTimeSlots()" required>
    <option value="">--Choose a Schedule--</option>
    <?php while ($row = $schedules->fetch_assoc()) : ?>
        <option value="<?= $row['day'] ?>"><?= $row['day'] ?></option>
    <?php endwhile; ?>
</select>


        <label for="time">Select Time:</label>
        <select id="time" name="time" required>
            <option value="">--Select Time--</option>
        </select>

        <label for="trainers">Select Trainer:</label>
        <select id="trainers" name="trainers" required>
            <option value="">--Choose a Trainer--</option>
            <?php while ($row = $trainers->fetch_assoc()) : ?>
                <option value="<?= $row['name'] ?>"><?= $row['name'] ?> - $<?= $row['price'] ?>/month</option>
            <?php endwhile; ?>
        </select>

        <label for="membership">Select Membership Plan:</label>
        <select id="membership" name="membership" required>
            <option value="">--Select Membership Plan--</option>
            <?php while ($row = $memberships->fetch_assoc()) : ?>
                <option value="<?= $row['plan_name'] ?>"><?= $row['plan_name'] ?> - $<?= $row['price'] ?>/month</option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Book Appointment</button>
    </form>
</section>

<footer>
    <p>&copy; 2025 FitZone Fitness Center. All Rights Reserved.</p>
</footer>
</body>
</html>