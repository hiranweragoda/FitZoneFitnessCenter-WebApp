<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $day = $_POST['day'];

    $result = $conn->query("SELECT morning, afternoon, evening FROM schedule WHERE day='$day'");
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<option value='{$row['morning']}'>{$row['morning']} (Morning)</option>";
            echo "<option value='{$row['afternoon']}'>{$row['afternoon']} (Afternoon)</option>";
            echo "<option value='{$row['evening']}'>{$row['evening']} (Evening)</option>";
        }
    } else {
        echo "<option value=''>No schedule available</option>";
    }
}
?>
