<?php
include 'db_connect.php';

// Delete Membership
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM memberships WHERE id=$id");
    header("Location: admin_memberships.php");
    exit();
}

// Add or Update Membership
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = isset($_POST['id']) ? $_POST['id'] : '';
    $plan_name = $_POST['plan_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    if ($id) {
        // Update
        $sql = "UPDATE memberships SET plan_name='$plan_name', description='$description', price='$price' WHERE id=$id";
    } else {
        // Insert
        $sql = "INSERT INTO memberships (plan_name, description, price) VALUES ('$plan_name', '$description', '$price')";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_memberships.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch Memberships
$result = $conn->query("SELECT * FROM memberships");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Memberships</title>
     <link rel="stylesheet" href="admin membership.css" />
    <link rel="stylesheet" href="admin_trainers.css">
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
    <h2>Manage Memberships</h2>
    <a href="add_membership.php">Add New membership</a>
 

    <!-- Membership List -->

    <table border="1">
        <tr>
            <th>Plan Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['plan_name'] ?></td>
            <td><?= $row['description'] ?></td>
            <td>$<?= $row['price'] ?></td>
            <td>
                <a href="admin_memberships.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>|
                <a href="edit_membership.php?id=<?= $row['id'] ?>">Edit</a> 
            </td>
        </tr>
        <?php } ?>
    </table>

    <script>
        function editMembership(id, name, desc, price) {
            document.getElementById('id').value = id;
            document.getElementById('plan_name').value = name;
            document.getElementById('description').value = desc;
            document.getElementById('price').value = price;
        }
    </script>
</body>
</html>
