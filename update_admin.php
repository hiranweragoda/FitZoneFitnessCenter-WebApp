<?php
include 'db_connect.php';

if (!isset($_GET['id'])) {
    header("Location: admin_manage.php");
    exit();
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM admin WHERE id=$id");
if ($result->num_rows == 0) {
    echo "Admin not found!";
    exit();
}

$admin = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $conn->query("UPDATE admin SET name='$name', email='$email', password='$password' WHERE id=$id");
    } else {
        $conn->query("UPDATE admin SET name='$name', email='$email' WHERE id=$id");
    }

    echo "<script>
        alert('Admin updated successfully!');
        window.location.href = 'admin_manage.php';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Admin</title>
    <link rel="stylesheet" href="admin_staff.css">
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
<?php include 'admin_staff.css'; ?>
</style>
<header>
    <div class="container">
        <h1><span class="orange-text">FitZone</span> Fitness Center</h1>
        <img src="gym3.png" alt="FitZone Logo" id="hero-logo">
    </div>
</header>
<body>
    <h2>Update Admin Details</h2>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($admin['name']) ?>" required><br>
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>" required><br>
        <label>New Password (Leave blank to keep current):</label>
        <input type="password" name="password"><br>
        <button type="submit" class="edit-trainer">Update Admin</button>
    </form>
</body>
</html>
