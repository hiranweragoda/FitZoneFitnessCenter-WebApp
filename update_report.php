<?php
$servername = "localhost";
$username = "root";  
$password = "";  
$dbname = "fitzone";  

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    die("Report ID is required.");
}

$report_id = $_GET['id'];
$report_text = "";

// Fetch the existing report details
$stmt = $conn->prepare("SELECT report_text FROM reports WHERE id = ?");
$stmt->bind_param("i", $report_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($report_text);
    $stmt->fetch();
} else {
    die("Report not found.");
}
$stmt->close();

// Handle form submission for update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['report_text'])) {
    $new_report_text = $_POST['report_text'];

    if (empty($new_report_text)) {
        echo "Report text is required!";
    } else {
        $update_stmt = $conn->prepare("UPDATE reports SET report_text = ? WHERE id = ?");
        $update_stmt->bind_param("si", $new_report_text, $report_id);

        if ($update_stmt->execute()) {
            echo "Report updated successfully.";
        } else {
            echo "Error: " . $update_stmt->error;
        }

        $update_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Report</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="update_report.css">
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

<h2>Update Report</h2>

<form action="update_report.php?id=<?php echo $report_id; ?>" method="POST">
    <textarea name="report_text" required><?php echo htmlspecialchars($report_text); ?></textarea>
    <br>
    <button type="submit">Update Report</button>
</form>

<a href="view_reports.php">Back to Reports</a>

</body>
</html>

<?php $conn->close(); ?>
