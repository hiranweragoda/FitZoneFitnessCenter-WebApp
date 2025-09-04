<?php
$servername = "localhost";
$username = "root";  
$password = "";  
$dbname = "fitzone";  

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($user_id);
        $stmt->fetch();
    } else {
        echo "User not found with this email.";
        exit();
    }
    $stmt->close();
}

$reports = [];
if ($user_id !== null) {
    $stmt = $conn->prepare("SELECT id, report_text, report_date FROM reports WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $reports[] = $row;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Reports</title>
    <link rel="stylesheet" href="home.css" />
    <link rel="stylesheet" href="report_management.css">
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

<h2>View Reports</h2>

<form action="view_reports.php" method="POST">
    <label for="email">User Email:</label>
    <input type="email" name="email" required>
    <button type="submit">Search Reports</button>
</form>

<?php if ($user_id !== null): ?>
    <h3>Existing Reports</h3>
    <table border="1">
        <tr>
            <th>Report ID</th>
            <th>Report Text</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        <?php if (!empty($reports)): ?>
            <?php foreach ($reports as $row): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['report_text']; ?></td>
                    <td><?php echo $row['report_date']; ?></td>
                    <td>
                        <a href='update_report.php?id=<?php echo $row['id']; ?>'>Update</a> | 
                        <a href='delete_report.php?id=<?php echo $row['id']; ?>' onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan='4'>No reports found</td></tr>
        <?php endif; ?>
    </table>
<?php endif; ?>

</body>
</html>

<?php $conn->close(); ?>
