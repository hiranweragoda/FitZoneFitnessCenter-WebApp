<?php
include 'db_connect.php'; // Ensure this contains the database connection

// Fetch all contacts from the database
$contacts_query = "SELECT * FROM contacts ORDER BY id DESC";
$contacts_result = $conn->query($contacts_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Management</title>
    <link rel="stylesheet" href="home.css"> 
    <link rel="stylesheet" href="contactt.css"><!-- Linking the CSS file -->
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
<h2>Contact Management</h2>
<section>

    
    <table border="1">
   
        <thead>
            <tr>
           
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Subject</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $contacts_result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phonenumber']); ?></td>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td>
                        <a class="delete-trainer" href="admin_delete_contact.php?id=<?php echo $row['id']; ?>" 
                           onclick="return confirm('Are you sure you want to delete this contact?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</section>

</body>
</html>
