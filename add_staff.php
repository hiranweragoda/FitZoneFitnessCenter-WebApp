<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password']; // Plain text password

    $stmt = $conn->prepare("INSERT INTO staff (name, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $password);

    if ($stmt->execute()) {
        header("Location: admin_staff.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Staff</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="admin_staff.css">
    <style>
        header, footer {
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

        body {
            background-image: url(new2.jpeg);
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
            margin: 0;
            font-family: Arial, sans-serif;
        }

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
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1><span class="orange-text">FitZone</span> Fitness Center</h1>
            <img src="gym3.png" alt="FitZone Logo" id="hero-logo">
        </div>
    </header>

    <h2>Add New Staff</h2>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" required><br>

        <label>Email:</label>
        <input type="email" name="email" required><br>

        <label>Phone:</label>
        <input type="text" name="phone" required><br>

        <label>Password:</label>
        <input type="password" name="password" required><br>

        <button type="submit" class="add-trainer">Add Staff</button>
    </form>
</body>
</html>
