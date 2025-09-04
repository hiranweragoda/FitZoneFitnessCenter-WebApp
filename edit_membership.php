<?php
include 'db_connect.php';

// Fetch membership details if ID is provided
$membership = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM memberships WHERE id=$id");
    $membership = $result->fetch_assoc();
}

// Update Membership
// Update Membership
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $plan_name = $_POST['plan_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $sql = "UPDATE memberships SET plan_name='$plan_name', description='$description', price='$price' WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Membership updated successfully!');
                window.location.href = 'admin_memberships.php';
              </script>";
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Membership</title>
    <link rel="stylesheet" href="login.css" />
  
    <link rel="stylesheet" href="edit_membership.css">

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
    <h2>Edit Membership</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $membership['id'] ?? '' ?>">
        <label>Plan Name:</label>
        <input type="text" name="plan_name" value="<?= $membership['plan_name'] ?? '' ?>" required>
        
        <label>Description:</label>
        <textarea name="description" required><?= $membership['description'] ?? '' ?></textarea>
        
        <label>Price:</label>
        <input type="number" name="price" step="0.01" value="<?= $membership['price'] ?? '' ?>" required>
        
        <button type="submit">Update</button>
    </form>
</body>
</html>