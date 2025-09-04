<?php
include 'db_connect.php';

// Get the POST data
$name = $_POST['name'];
$email = $_POST['email'];
$plan_id = $_POST['plan_id'];
$plan_name = $_POST['plan_name'];

// Prepare SQL to insert the registration into the database
$sql = "INSERT INTO membership_registrations (name, email, plan_id, plan_name) VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssis", $name, $email, $plan_id, $plan_name);

if ($stmt->execute()) {
    echo "You have successfully registered for the plan.";
} else {
    echo "Error: Could not register for the plan.";
}

$stmt->close();
$conn->close();
?>
