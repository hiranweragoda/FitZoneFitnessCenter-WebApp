<?php
include 'db_connect.php';

// Check if the staff ID is provided
if (!isset($_GET['id'])) {
    header("Location: admin_staff.php");
    exit();
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM staff WHERE id=$id");

if ($result->num_rows == 0) {
    echo "Staff member not found!";
    exit();
}

$staff = $result->fetch_assoc();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Update password only if a new one is provided
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $conn->query("UPDATE staff SET name='$name', email='$email', phone='$phone', password='$password' WHERE id=$id");
    } else {
        $conn->query("UPDATE staff SET name='$name', email='$email', phone='$phone' WHERE id=$id");
    }

    header("Location: admin_staff.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Staff</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="admin_staff.css">
</head>
<style>      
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
header {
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


</style>
<header>
        <div class="container">
        <h1><span class="orange-text">FitZone</span> Fitness Center</h1>
        <img src="gym3.png" alt="FitZone Logo" id="hero-logo">
          
         
        </div>
    </header>
<body>
    <h2>Update Staff Details</h2>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?= $staff['name'] ?>" required><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?= $staff['email'] ?>" required><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="<?= $staff['phone'] ?>" required><br>

        <label>New Password (Leave blank to keep the same):</label>
        <input type="password" name="password"><br>

        <button type="submit" class="edit-trainer">Update Staff</button>
    </form>
</body>
</html>
