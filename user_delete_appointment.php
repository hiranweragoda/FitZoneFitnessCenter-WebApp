<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['id'])) {
        $appointment_id = $_POST['id'];

        $sql = "DELETE FROM appointments WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $appointment_id);

        if ($stmt->execute()) {
            header("Location: view_profile.php?msg=deleted");
        } else {
            echo "Error deleting appointment.";
        }

        $stmt->close();
    }
}
$conn->close();
?>
