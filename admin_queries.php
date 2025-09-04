<?php
include 'db_connect.php';

// Delete Query
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM queries WHERE id=$id");
    header("Location: admin_queries.php");
    exit();
}

$result = $conn->query("SELECT * FROM queries ORDER BY submitted_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Queries</title>
    <link rel="stylesheet" href="admin_staff1.css">
    <link rel="stylesheet" href="admin_staff.css">
</head>
<style>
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
table {
    width: 90%;
    margin: 30px auto;
    background: rgba(255, 255, 255, 0.9);
    border-collapse: collapse;
}
table th, table td {
    padding: 10px;
    border: 1px solid #ddd;
}
.edit-trainer, .delete-trainer {
    padding: 5px 10px;
    text-decoration: none;
    color: white;
    border-radius: 4px;
}
.delete-trainer {
    background-color: red;
}
</style>
<body>
    <header>
        <div class="container">
            <h1><span class="orange-text">FitZone</span> Fitness Center</h1>
            <img src="gym3.png" alt="FitZone Logo" id="hero-logo">
        </div>
    </header>

    <h2>Manage Queries</h2>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Submitted At</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
            <td><?= $row['submitted_at'] ?></td>
            <td>
                <a href="admin_queries.php?delete=<?= $row['id'] ?>" class="delete-trainer" onclick="return confirm('Delete this query?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
