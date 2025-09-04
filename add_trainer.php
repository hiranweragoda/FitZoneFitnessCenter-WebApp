<?php
include 'db_connect.php';
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $image = $_POST['image'];

    $sql = "INSERT INTO trainers (name, category, price, email, phone, image) 
            VALUES ('$name', '$category', '$price', '$email', '$phone', '$image')";

    if ($conn->query($sql) === TRUE) {
        $success = true;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Trainer</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="add_trainers.css">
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
            background-size: 100% 100%;
            margin: 0;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }
        #hero-logo {
            position: absolute;
            top:30px;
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

    <h2>Add New Trainer</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Trainer Name" required>
        <select name="category">
            <option value="Gents">Gents</option>
            <option value="Ladies">Ladies</option>
            <option value="Professional">Professional</option>
        </select>
        <input type="number" name="price" placeholder="Price" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <input type="text" name="image" placeholder="Image URL" required>
        <button type="submit">Add Trainer</button>
    </form>

    <!-- Success alert and redirect -->
    <script>
        <?php if ($success): ?>
            alert("Trainer added successfully!");
            window.location.href = "admin_trainers.php";
        <?php endif; ?>
    </script>
</body>
</html>
