<?php
session_start();

// Database connection parameters
$server = "localhost";
$username = "root";
$password = "";
$database = "fitzone_gym";

// Create connection
$conn = new mysqli($server, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Check if username and password are set
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare and execute SQL statement
    $sql = "SELECT username, password FROM customers WHERE username='$username'";
    $result = $conn->query($sql);

    // Check if user exists
    if ($result->num_rows > 0) {
        $row = $result->fetch_row(); // Using fetch_row() to get a numeric array
        // Verify password
        if ($password == $row[1]) { // Accessing password using numeric index
            $_SESSION['username'] = $row[0]; // Accessing username using numeric index
            // Redirect to dashboard
            header("Location: welcomepg.php");
            exit();
        } else {
            echo "Incorrect Password! Try Again.";
        }
    } else {
        echo "User  Not Found! Please Sign-Up.";
    }
} else {
    echo "Please enter your username and password.";
}

// Close the connection
$conn->close();
?>