<?php
include 'db_connect.php';

// Delete Registration
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM membership_registrations WHERE id=$id");
    header("Location: admin_membership.php");
    exit();
}

// Fetch Membership Registrations
$result = $conn->query("SELECT mr.id, mr.name, mr.email, mr.plan_name, mr.created_at FROM membership_registrations mr JOIN memberships m ON mr.plan_id = m.id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Membership Registrations</title>
    <link rel="stylesheet" href="admin_membership.css" />
    <link rel="stylesheet" href="admin_trainers.css">
</head>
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
    top: 20px;
    left: 20px;
    max-width: 120px;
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
    <h2>Manage Membership Registrations</h2>

    <!-- Membership Registrations List -->
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Plan</th>
            <th>Registration Date</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['plan_name'] ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <a href="admin_memberships.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
