<?php
include 'db_connect.php'; // Ensure this contains the connection to your database

// Fetch all payments
$payments_query = "SELECT p.id, p.user_name, p.user_email, p.user_phone, m.plan_name, t.name as trainer_name, p.total_amount, p.payment_date 
                   FROM payments p
                   JOIN memberships m ON p.membership_id = m.id
                   JOIN trainers t ON p.trainer_id = t.id";
$payments_result = $conn->query($payments_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="payment managment.css">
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
<body>

<header>
<h1><span class="orange-text">FitZone</span> Fitness Center</h1>
<img src="gym3.png" alt="FitZone Logo" id="hero-logo">
</header>

<section>
    <h2>Payments Overview</h2>
     <!-- Add Payment Link -->
     <a href="pay.php" >Add Payment</a>
    <table border="1">
      
        <thead>
            <tr>
                <th>User Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Membership</th>
                <th>Trainer</th>
                <th>Total Amount</th>
                <th>Payment Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $payments_result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['user_name']; ?></td>
                    <td><?php echo $row['user_email']; ?></td>
                    <td><?php echo $row['user_phone']; ?></td>
                    <td><?php echo $row['plan_name']; ?></td>
                    <td><?php echo $row['trainer_name']; ?></td>
                    <td>LKR <?php echo $row['total_amount']; ?></td>
                    <td><?php echo $row['payment_date']; ?></td>
                    <td>
                   
                        <a href="admin_edit_payment.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                        <a href="admin_delete_payment.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this payment?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</section>

</body>
</html>
