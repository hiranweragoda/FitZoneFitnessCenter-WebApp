<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fitzone";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['user_email'];
    $password = $_POST['user_password'];

    // Admin login from DB
    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $adminResult = $stmt->get_result();

    if ($adminResult->num_rows > 0) {
        echo "<script>
            alert('Admin login successful!');
            window.location.href = 'admin_dash.html';
        </script>";
        exit;
    }

    // Staff login
    $stmt = $conn->prepare("SELECT * FROM staff WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $staffResult = $stmt->get_result();

    if ($staffResult->num_rows > 0) {
        echo "<script>
            alert('Staff login successful!');
            window.location.href = 'staff_dash.html';
        </script>";
        exit;
    }

    // User login
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $userResult = $stmt->get_result();

    if ($userResult->num_rows > 0) {
        echo "<script>
            alert('User login successful!');
            window.location.href = 'user_dash.html';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Invalid email or password!');
            window.location.href = 'login.html';
        </script>";
        exit;
    }
}
?>
