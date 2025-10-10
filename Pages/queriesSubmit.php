<?php

$server = "localhost";
$username = "root";
$password = "";
$database = "fitzone_gym"; // Fixed the typo here

$conn = new mysqli($server, $username, $password, $database); // Fixed the typo here

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$query = $_POST['query'];

$sql = "INSERT INTO queries (name, email, query) VALUES ('$name', '$email', '$query')";

if ($conn->query($sql) === TRUE) {
    echo "<link rel='stylesheet' type='text/css' href='style/CSS.css'>
            <div class='container-main'>
            <nav>
            <a href='#' class='logo'>
                <img src='../Image/Logo.png' alt='Fitness Center Logo'>
            </a>
            </nav>
            <div class='sign-form-box-wl'>
            <h1>Query Submitted! Thank You!</h1>
            <div class='btn-field'>
            <button type='button' id='signinBtn'><a href='contact.html#query-sec'>Back</a></button>
            </div>
            </div>
            </div>";
} else {
    echo "<link rel='stylesheet' type='text/css' href='style/CSS2.css'>
            <div class='container-main'>
            <nav>
            <a href='#' class='logo'>
                <img src='../Image/Logo.png' alt='Fitness Center Logo'>
            </a>
            </nav>
            <div class='sign-form-box-wl'>
            <h1>Query Did Not Submit! Try Again!</h1>
            <div class='btn-field'>
            <button type='button' id='backBtn'><a href='contact.html#query-sec'>Back</a></button>
            </div>
            </div>
            </div>";
}

$conn->close();

?>
