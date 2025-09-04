<?php
include 'db_connect.php';
$result = $conn->query("SELECT * FROM schedule");
?>
<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title>FitZone Gym Schedule</title>
    <link rel="stylesheet" href="home.css" />
    <link rel="stylesheet" href="membership.css" />
    <link rel="stylesheet" href="schedule.css" />
    <style>
       /* Search Bar Styles */
       #menuSearchBar {
    padding: 8px;
    margin: 10px 0;
    width: 200px;
    border: 2px solid rgb(0, 229, 255); /* Changed border color to orange */
    border-radius: 50px; /* Makes the search bar circular */
    font-size: 16px;
    margin-bottom: 20px; /* Added margin to create space between search and menu */
}

        /* Menu Bar Styles */
        .nav-links {
    display: flex;
    justify-content: space-between; /* Space between menu items */
    gap: 1rem;
    background: rgba(255, 255, 255, 0.2); /* Semi-transparent white */
    padding: 10px; /* Added padding for spacing */
    border-radius: 30px; /* Rounded corners */
    overflow: hidden; /* Ensures the rounded corners are preserved */
    backdrop-filter: blur(10px); /* Blur effect for glassmorphism */
    -webkit-backdrop-filter: blur(10px); /* For Safari support */
    border: 1px solid rgba(255, 255, 255, 0.3); /* Light border for contrast */
}

        .nav-links li {
            list-style-type: none; /* Removes default list styling */
        }

        .nav-links li a {
            color: white; /* White text color */
            text-decoration: none; /* Removes underline from links */
            padding: 10px 15px; /* Adds padding around the text for clickable area */
        }

        /* Menu Links hover effect */
        .nav-links li a:hover {
            text-decoration: underline; /* Underline links on hover */
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            header .container {
                flex-direction: column;
                text-align: center;
            }

            .nav-links {
                flex-direction: column;
                gap: 0.5rem;
                width: 100%; /* Full-width on small screens */
                border-radius: 0; /* Remove rounding for mobile */
            }

            #menuSearchBar {
                width: 100%; /* Full-width on small screens */
                margin-bottom: 10px;
            }
        }
/* Menu Links hover effect */
.nav-links li a:hover {
    background-color: rgb(245, 129, 6); /* Set background to black on hover */
    color: white; /* Ensure text remains white */
    border-radius: 30px; /* Make the button rounded */
    text-decoration: none; /* Remove underline */
}
#hero-logo {
    position: absolute;
    top: 10px;
    left: 10px; /* Moves the logo to the left */
    max-width: 120px; /* Adjust size as needed */
    height: auto;
}
.orange-text {
    color: orange;
}

    </style>
    <script>
               function searchMenu() {
            let input = document.getElementById('menuSearchBar').value.toLowerCase(); // Updated to use the new ID
            let links = document.querySelectorAll('.nav-links li');
            
            links.forEach(link => {
                let text = link.textContent.toLowerCase();
                if (text.includes(input)) {
                    link.style.display = "block";
                } else {
                    link.style.display = "none";
                }
            });
        }
    </script>
</head>
<body>

<header>
                  
        <div class="container">
     
        <img src="gym3.png" alt="FitZone Logo" id="hero-logo">
            <nav>
                <!-- Updated ID for the search bar -->
              
                <ul class="nav-links">
                    <li><a href="HTMLPage1.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="membership.php">Membership</a></li>
                    <li><a href="schedule.php">Schedule</a></li>
                    <li><a href="Facilities.html">Facilities</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="trainers.php">Trainers</a></li>
                    <li><a href="view_feedback.php">Feedback</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="login.html">Login</a></li>
                </ul>
                <h1><span class="orange-text">FitZone</span> Fitness Center</h1>

                <input type="text" id="menuSearchBar" onkeyup="searchMenu()" placeholder="Search menu...">
            </nav>
        </div>
    </header>

<div class="schedule-container">
    <h2 class="schedule-title">FitZone Gym Weekly Schedule</h2>
    <table class="schedule-table">
        <thead>
            <tr>
                <th>Day</th>
                <th>Morning</th>
                <th>Afternoon</th>
                <th>Evening</th>
                <th>Option</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['day'] ?></td>
                    <td><?= $row['morning'] ?></td>
                    <td><?= $row['afternoon'] ?></td>
                    <td><?= $row['evening'] ?></td>
                    <td><button class="buy-button" onclick="loginMessage()">Try</button></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<script>
        function loginMessage() {
    alert("Please log in first to Try to Schedule!");
}

    </script>

    <footer>
        <p>&copy;  2025  FitZone Fitness Center. All Rights Reserved.</p>
        <nav>
            <ul class="footer-nav">
                <li><a href="#privacy-policy">Privacy Policy</a></li>
                <li><a href="#terms-of-service">Terms of Service</a></li>
            </ul>
        </nav>
    </footer>

</body>
</html>