<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password']; // Storing password in plain text
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];

    // Database connection
    $server = "localhost";
    $username = "root";
    $passwordDB = ""; // Your database password
    $database = "fitzone_gym"; // Your database name

    // Create connection
    $conn = new mysqli($server, $username, $passwordDB, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO members (name, email, password, phone, address,height,weight) VALUES (?, ?, ?, ?, ?,?,?)");
    $stmt->bind_param("sssssss", $name, $email, $password, $phone, $address,$height,$weight); // No hashing

    // Execute the statement
    if ($stmt->execute()) {
        echo "<p>New member registered successfully!</p>";
    } else {
        echo "<p>Error: " . $stmt->error . "</p>";
    }

    // Close connections
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Registration</title>
    <link rel="stylesheet" href="style/MCSS.css"> <!-- Link to the external CSS file -->
</head>
<body>
    <div class="container">
        <h2>Member Registration Form</h2>
        <form action="" method="post">
        <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" required>

            <label for="address">Address:</label>
            <textarea id="address" name="address" required></textarea>

            <label for="height">Height (in cm):</label>
            <input type="number" id="height" name="height" required min="0" step="0.1">

            <label for="weight">Weight (in kg):</label>
            <input type="number" id="weight" name="weight" required min="0" step="0.1">

            <button type="submit">Register</button><br><br>

            <a href="home.html">
                <button1 type="button1">Back</button> </a>
        </form>
    </div>
    
</body>
</html>