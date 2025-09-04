<?php
include 'db_connect.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM trainers WHERE id=$id");
$trainer = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $image = $_POST['image'];

    $conn->query("UPDATE trainers SET name='$name', category='$category', price='$price', email='$email', phone='$phone', image='$image' WHERE id=$id");
    header("Location: admin_trainers.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Trainer</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="add_trainers.css">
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
    <h2>Edit Trainer</h2>
    <form method="POST">
    <label> Name:</label>
        
<input type="text" name="name" value="<?= $trainer['name'] ?>" required>
<label> Category:</label>
        <select name="category">
            <option value="Gents">Gents</option>
            <option value="Ladies">Ladies</option>
            <option value="Professional">Professional</option>
        </select>
        <label> Price:</label>
        <input type="number" name="price" value="<?= $trainer['price'] ?>" required>
        <label> Email:</label>
        <input type="email" name="email" value="<?= $trainer['email'] ?>" required>
        <label> phone:</label>
        <input type="text" name="phone" value="<?= $trainer['phone'] ?>" required>
        <label> image:</label>
        <input type="text" name="image" value="<?= $trainer['image'] ?>" required>
        <button type="submit">Update Trainer</button>
    </form>
</body>
</html>
