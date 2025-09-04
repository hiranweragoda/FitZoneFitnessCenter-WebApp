<?php
include 'db_connect.php'; // Ensure this contains the connection to your database

// Fetch payment data based on ID
$payment_id = $_GET['id'];
$payment_query = "SELECT * FROM payments WHERE id = ?";
$stmt = $conn->prepare($payment_query);
$stmt->bind_param("i", $payment_id);
$stmt->execute();
$payment_result = $stmt->get_result();
$payment_data = $payment_result->fetch_assoc();

// Fetch trainers, memberships, and schedules
$trainers_query = "SELECT id, name, price FROM trainers";
$trainers_result = $conn->query($trainers_query);

$memberships_query = "SELECT id, plan_name, price FROM memberships";
$memberships_result = $conn->query($memberships_query);

$schedule_query = "SELECT * FROM schedule";
$schedule_result = $conn->query($schedule_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payment</title>
    <link rel="stylesheet" href="StyleSheet2.css">
    <link rel="stylesheet" href="pay sheet.css">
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
top:1px;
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
    <h2>Edit Payment</h2>
    <form action="admin_update_payment.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $payment_data['id']; ?>">

        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="<?php echo $payment_data['user_name']; ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo $payment_data['user_email']; ?>" required>

        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" value="<?php echo $payment_data['user_phone']; ?>" required>

        <label for="schedule">Select Schedule</label>
        <select id="schedule" name="schedule" required>
            <?php while ($row = $schedule_result->fetch_assoc()) { ?>
                <option value="<?php echo $row['id']; ?>" <?php if ($row['id'] == $payment_data['schedule_id']) echo 'selected'; ?>>
                    <?php echo $row['day']; ?>
                </option>
            <?php } ?>
        </select>

        <label for="membership">Select Membership</label>
<select id="membership" name="membership" required onchange="updateTotal()">
    <option value="">--Choose Membership--</option>
    <?php while ($row = $memberships_result->fetch_assoc()) { ?>
        <option value="<?php echo $row['id']; ?>" data-price="<?php echo $row['price']; ?>" <?php if ($row['id'] == $payment_data['membership_id']) echo 'selected'; ?>>
            <?php echo $row['plan_name']; ?> (Price: LKR <?php echo $row['price']; ?>)
        </option>
    <?php } ?>
</select>

<label for="doctor">Select Trainer</label>
<select id="doctor" name="doctor" required onchange="updateTotal()">
    <option value="">--Choose Trainer--</option>
    <?php while ($row = $trainers_result->fetch_assoc()) { ?>
        <option value="<?php echo $row['id']; ?>" data-price="<?php echo $row['price']; ?>" <?php if ($row['id'] == $payment_data['trainer_id']) echo 'selected'; ?>>
            <?php echo $row['name']; ?> (Price: LKR <?php echo $row['price']; ?>)
        </option>
    <?php } ?>
</select>

<label for="additional-charges">Additional Charges (LKR)</label>
<input type="number" id="additional-charges" name="additional-charges" value="<?php echo $payment_data['additional_charges']; ?>" required oninput="updateTotal()">

<label for="total-amount">Total Amount (LKR)</label>
<input type="text" id="total-amount" name="total-amount" value="<?php echo $payment_data['total_amount']; ?>" readonly>


        <button type="submit">Update Payment</button>
    </form>
</section>

<script>
    function updateTotal() {
    const doctor = document.getElementById('doctor');
    const membership = document.getElementById('membership');
    const additionalCharges = parseFloat(document.getElementById('additional-charges').value) || 0;
    
    // Get prices from the selected trainer and membership
    const doctorPrice = parseFloat(doctor.options[doctor.selectedIndex].getAttribute('data-price')) || 0;
    const membershipPrice = parseFloat(membership.options[membership.selectedIndex].getAttribute('data-price')) || 0;
    
    // Calculate total
    const total = doctorPrice + membershipPrice + additionalCharges;
    
    // Display the total amount
    document.getElementById('total-amount').value = total.toFixed(2);
}

// Call updateTotal when the page loads to initialize the total amount correctly
window.onload = function() {
    updateTotal();
};

</script>

</body>
</html>
