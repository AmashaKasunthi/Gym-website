<?php

$server = "localhost";
$username = "root";
$password = "";
$database = "fitzone_gym";  // Fixed typo: changed $databse to $database

$conn = new mysqli($server, $username, $password, $database);  // Used $database instead of $databse

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Check if form is submitted before accessing $_POST values
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if all necessary POST fields are set
    if (isset($_POST['name'], $_POST['email'], $_POST['phone'], $_POST['date'], $_POST['time'], $_POST['trainer'], $_POST['message'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $date = $_POST['date'];
        $time = $_POST['time'];
        $trainer = $_POST['trainer'];
        $message = $_POST['message'];

        // Format the time input to ensure it's in the correct format
        $formattedTime = date("H:i", strtotime($time));

        // Prepare the SQL query with placeholders to prevent SQL injection
        $sql = "INSERT INTO appointments (name, email, phone, date, time, trainer, message) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        // Prepare and bind the statement
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssss", $name, $email, $phone, $date, $formattedTime, $trainer, $message);

        // Execute the statement
        if ($stmt->execute()) {
            echo "<link rel='stylesheet' type='text/css' href='style/CSS.css'>
                    <div class='container-main'>
                    <nav>
                    <a href='#' class='logo'>
                        <img src='../Image/Logo.png' alt='Fitness Center Logo'>
                    </a>
                    
                    </nav>
                    <div class='sign-form-box-wl'>
                    <h1>Appointment Made Successfully!</h1>
                    
                    <div class='btn-field'>
                    <button type='submit' id='signinBtn'><a href='contact.html#apts'>Back</a></button>
                    </div>
                    </div>
                    </div>";
        } else {
            echo "<link rel='stylesheet' type='text/css' href='style/CSS.css'>
                    <div class='container-main'>
                    <nav>
                    <a href='#' class='logo'>
                        <img src='../Image/Logo.png' alt='Fitness Center Logo'>
                    </a>
                    
                    </nav>
                    <div class='sign-form-box-wl'>
                    <h1>Appointment Did Not Submit! Try Again!</h1>
                    <div class='btn-field'>
                    <button type='button' id='backBtn'><a href='contact.html'>Back</a></button>
                    </div>
                    </div>
                    </div>";
        }

        // Close the prepared statement
        $stmt->close();
    
}      
}

$conn->close();

?>
