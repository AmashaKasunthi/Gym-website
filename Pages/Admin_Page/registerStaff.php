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

        // Prepare the SQL statement
        $stmt = $conn->prepare("INSERT INTO stafflog (username, password) VALUES (?, ?)");

        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        // Bind parameters (ensure the variable name is correct: $password, not $Password)
        $stmt->bind_param("ss", $name, $password);

        // Execute the statement
        if ($stmt->execute()) {
            echo "<p>Staff Registration Successful! <a href='loginStaff.html'>Login</a></p>";
        } else {
            echo "<p>Error: Could not register. SQL Error: " . $stmt->error . "</p>";
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "<p>Both name and password are required.</p>";
    }
}

// Close the database connection
$conn->close();
?>
