<?php
include 'db_connect.php';

$email = $_POST['email'];

$stmt = $conn->prepare("DELETE FROM membership_registrations WHERE email = ?");
$stmt->bind_param("s", $email);

if ($stmt->execute()) {
    echo "Membership cancelled successfully.";
} else {
    echo "Error cancelling membership.";
}
?>
