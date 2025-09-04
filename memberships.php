<?php
include 'db_connect.php';
$result = $conn->query("SELECT * FROM memberships");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>FitZone Membership</title>
    <link rel="stylesheet" href="home.css" />
    <link rel="stylesheet" href="membership.css" />
    <style>
        /* Your styles for nav bar and responsiveness */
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
            background-size: cover;
            margin: 0;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }
        #hero-logo {
            position: absolute;
            top:30px;
            left: 20px;
            max-width: 120px;
            height: auto;
        }
        .orange-text {
            color: orange;
        }
        .membership-card {
            background-color: white;
            border-radius: 20px;
            padding: 20px;
            width: 300px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .buy-button {
            background-color: #f57c00;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            margin: 5px;
        }
        .selected-button {
            background-color: green;
            cursor: default;
        }
        .cancel-button {
            background-color: #f44336;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            margin: 5px;
        }
        .button-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }
        #popupForm {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.6);
            z-index: 1000;
        }
        #popupForm > div {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            max-width: 400px;
            margin: 100px auto;
            text-align: center;
        }
        #cancelPopup {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.6);
            z-index: 1000;
        }
        #cancelPopup > div {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            max-width: 400px;
            margin: 100px auto;
            text-align: center;
        }
        footer {
            margin-top: 30px;
            text-align: center;
            background-color: #f1f1f1;
            padding: 15px;
        }
    </style>
</head>
<body>

<header>
    <h1><span class="orange-text">FitZone</span> Fitness Center</h1>
    <img src="gym3.png" alt="FitZone Logo" id="hero-logo">
</header>

<div class="membership-container">
    <?php while ($row = $result->fetch_assoc()) { ?>
        <div class="membership-card">
            <h3><?= $row['plan_name'] ?></h3>
            <p><?= $row['description'] ?></p>
            <p class="price">$<?= $row['price'] ?>/month</p>
            <div class="button-container">
                <button 
                    class="buy-button" 
                    id="button-<?= $row['id'] ?>"
                    data-plan-id="<?= $row['id'] ?>" 
                    onclick="openForm('<?= $row['id'] ?>', '<?= $row['plan_name'] ?>')">
                    Select
                </button>
                <button 
                    class="cancel-button" 
                    id="cancel-<?= $row['id'] ?>"
                    data-plan-id="<?= $row['id'] ?>" 
                    onclick="openCancelForm('<?= $row['id'] ?>')"
                    style="display: none;">
                    Cancel
                </button>
            </div>
        </div>
    <?php } ?>
</div>

<!-- Select Plan Popup Form -->
<div id="popupForm">
    <div>
        <h3>Select Plan</h3>
        <input type="hidden" id="selectedPlanId">
        <input type="hidden" id="selectedPlanName">
        <input type="text" id="userName" placeholder="Enter your name"><br><br>
        <input type="email" id="userEmail" placeholder="Enter your email"><br><br>
        <button onclick="submitPlan()">Submit</button>
        <button onclick="closeForm()">Cancel</button>
    </div>
</div>

<!-- Cancel Plan Popup Form -->
<div id="cancelPopup">
    <div>
        <h3>Cancel Plan</h3>
        <input type="hidden" id="cancelPlanId">
        <input type="email" id="cancelEmail" placeholder="Enter your email"><br><br>
        <button onclick="cancelPlan()">Confirm Cancellation</button>
        <button onclick="closeCancelForm()">Cancel</button>
    </div>
</div>

<script>
    function openForm(planId, planName) {
        document.getElementById('selectedPlanId').value = planId;
        document.getElementById('selectedPlanName').value = planName;
        document.getElementById('popupForm').style.display = 'block';
    }

    function closeForm() {
        document.getElementById('popupForm').style.display = 'none';
    }

    function openCancelForm(planId) {
        document.getElementById('cancelPlanId').value = planId;
        document.getElementById('cancelPopup').style.display = 'block';
    }

    function closeCancelForm() {
        document.getElementById('cancelPopup').style.display = 'none';
    }

    function submitPlan() {
        const name = document.getElementById('userName').value;
        const email = document.getElementById('userEmail').value;
        const planId = document.getElementById('selectedPlanId').value;
        const planName = document.getElementById('selectedPlanName').value;

        if (name === "" || email === "") {
            alert("Please fill in all fields.");
            return;
        }

        const xhr = new XMLHttpRequest();
        xhr.open("POST", "register_plan.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onload = function () {
            alert(this.responseText);
            localStorage.setItem('selectedPlanEmail', email);
            localStorage.setItem('selectedPlanId', planId);
            updateSelectedButtons();
            closeForm();
        };
        xhr.send(`name=${name}&email=${email}&plan_id=${planId}&plan_name=${planName}`);
    }

    function cancelPlan() {
        const email = document.getElementById('cancelEmail').value;
        const planId = document.getElementById('cancelPlanId').value;

        if (email === "") {
            alert("Please enter your email.");
            return;
        }

        const xhr = new XMLHttpRequest();
        xhr.open("POST", "cancel_plan.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onload = function () {
            alert(this.responseText);
            if (this.responseText.includes("successfully")) {
                if (localStorage.getItem('selectedPlanEmail') === email) {
                    localStorage.removeItem('selectedPlanEmail');
                    localStorage.removeItem('selectedPlanId');
                    updateSelectedButtons();
                }
                closeCancelForm();
            }
        };
        xhr.send(`email=${email}&plan_id=${planId}`);
    }

    function updateSelectedButtons() {
        const selectedPlanId = localStorage.getItem('selectedPlanId');
        const selectedEmail = localStorage.getItem('selectedPlanEmail');
        
        const buttons = document.querySelectorAll('.buy-button');
        const cancelButtons = document.querySelectorAll('.cancel-button');
        
        buttons.forEach(btn => {
            const btnPlanId = btn.getAttribute('data-plan-id');
            if (btnPlanId === selectedPlanId && selectedEmail) {
                btn.textContent = 'Selected';
                btn.classList.add('selected-button');
                btn.disabled = true;
                document.getElementById(`cancel-${btnPlanId}`).style.display = 'inline-block';
            } else {
                btn.textContent = 'Select';
                btn.classList.remove('selected-button');
                btn.disabled = false;
                document.getElementById(`cancel-${btnPlanId}`).style.display = 'none';
            }
        });
    }

    window.onload = function() {
        updateSelectedButtons();
    };
</script>

</body>
</html>