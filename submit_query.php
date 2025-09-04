<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    $conn->query("INSERT INTO queries (name, email, message) VALUES ('$name', '$email', '$message')");
    echo "<script>alert('Query submitted successfully!'); window.location.href='submit_query.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Query - FitZone</title>
    <link rel="stylesheet" href="admin_staff1.css">
    <link rel="stylesheet" href="admin_staff.css">
</head>
<style>
/* Reuse existing styles */
<?php include("admin_staff.css"); ?>
<?php include("admin_staff1.css"); ?>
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

form {
    background-color: rgba(255, 255, 255, 0.9);
    max-width: 500px;
    margin: 50px auto;
    padding: 2rem;
    border-radius: 10px;
}
form input, form textarea {
    width: 100%;
    padding: 0.7rem;
    margin-bottom: 1rem;
    border: 1px solid #ccc;
    border-radius: 5px;
}
form button {
    background-color: orange;
    color: white;
    border: none;
    padding: 0.7rem 1.5rem;
    cursor: pointer;
    border-radius: 5px;
}
</style>
<body>
    <header>
        <div class="container">
            <h1><span class="orange-text">FitZone</span> Fitness Center</h1>
            <img src="gym3.png" alt="FitZone Logo" id="hero-logo">
        </div>
    </header>

    <form method="POST">
        <h2>Submit Your Query</h2>
        <input type="text" name="name" required placeholder="Your Name">
        <input type="email" name="email" required placeholder="Your Email">
        <textarea name="message" rows="5" required placeholder="Your Message"></textarea>
        <button type="submit">Submit Query</button>
    </form>
</body>
</html>
