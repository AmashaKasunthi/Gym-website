<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "fitzone_gym";

// Create database connection
$conn = new mysqli($server, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
        $name = trim($_POST['name']);
        $password = trim($_POST['password']);
    
        // Ensure both fields are provided
        if (!empty($name) && !empty($password)) {
            // No hashing, store the password as plain text
            $plainPassword = $password;
    
            // Construct the SQL statement directly
            $sql = "INSERT INTO admin (username, password) VALUES ('$name', '$plainPassword')";
    
            // Execute the statement
            if ($conn->query($sql) === TRUE) {
                echo "<p>Admin Registration Successful! <a href='loginAdmin.html'>Login</a></p>";
            } else {
                echo "<p>Error: Could not register. Please try again later.</p>";
            }
        } else {
            echo "<p>Both name and password are required.</p>";
        }
    }
    
    // Close the database connection
    $conn->close();
    ?>