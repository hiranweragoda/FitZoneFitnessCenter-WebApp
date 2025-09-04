<?php
// Start the session to maintain user info
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fitzone";  // Adjust the database name as necessary

$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variable to hold report details
$report = null;
$error = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // Fetch user_id based on the email entered
    $query = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // If the email exists, fetch the user_id
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_id = $user['id'];

        // Now fetch the reports associated with this user_id
        $query = "SELECT id, report_text, report_date FROM reports WHERE user_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        // If reports are found, store them
        if ($result->num_rows > 0) {
            $report = $result->fetch_assoc(); // Fetch the first report
        } else {
            $error = "No reports found for this email.";
        }
    } else {
        $error = "No user found with this email.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View  Report</title>
    
    <link rel="stylesheet" href="user report.css">
</head>
<body>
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
    top:20px;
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

<section>
    <h2>View Your  Report</h2>
    <form action="view_report.php" method="POST">
        <label for="email">Enter Your Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
        <button type="submit">View Report</button>
    </form>

    <?php if ($report): ?>
        <h3>Report Details</h3>
        <p><strong>Report ID:</strong> <?php echo htmlspecialchars($report['id']); ?></p>
        <p><strong>Report Text:</strong> <?php echo nl2br(htmlspecialchars($report['report_text'])); ?></p>
        <p><strong>Date:</strong> <?php echo $report['report_date']; ?></p>
    <?php elseif (isset($error)): ?>
        <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
</section>

</body>
</html>
