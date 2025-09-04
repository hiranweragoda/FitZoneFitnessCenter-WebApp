<?php
include 'db_connect.php';

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM staff WHERE id=$id");
    header("Location: admin_staff.php");
    exit();
}

// Fetch all staff members
$result = $conn->query("SELECT * FROM staff");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Staff</title>
    <link rel="stylesheet" href="admin_staff1.css" />
    <link rel="stylesheet" href="admin_staff.css">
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
    
    <h2>Manage Staff</h2>
    <a href="add_staff.php" class="add-trainer">Add New Staff</a>
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td>
    <a href="update_staff.php?id=<?= $row['id'] ?>" class="edit-trainer">Edit</a>
    <a href="admin_staff.php?delete=<?= $row['id'] ?>" class="delete-trainer" onclick="return confirm('Are you sure?')">Delete</a>
</td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
