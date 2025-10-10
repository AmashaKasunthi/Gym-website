<?php

$server = "localhost";
$username = "root";
$password = "";
$database = "fitzone_gym";

$conn = new mysqli ($server,$username,$password,$database);

if($conn->connect_error){
    die("Connection Failed: " .$conn->connect_error);
}

$username = isset($_POST['username']) ? $_POST['username'] : null;
$password = isset($_POST['password']) ? $_POST['password'] : null;
$email = isset($_POST['email']) ? $_POST['email'] : null;

$sql = "INSERT INTO customers (username, email, password) VALUES ('$username', '$email', '$password')";


if($conn->query($sql)=== TRUE){
    echo "<link rel='stylesheet' type='text/css' href='style/CSS.css'>
            <div class='container-main'>
            <nav>
            <a href='#' class='logo'>
               <img src='../Image/Logo.png' alt='Fitness Center Logo'>
            </a>
            
            </nav>
            <div class='sign-form-box-wl'>
            <h1>Account Created Successfully!</h1>
            
            <div class='btn-field'>
            <button type='submit' id='signinBtn'><a href='sign-in.html'>Login</a></button>
            </div>
            </div>
            </div>";
}else{
    echo "<link rel='stylesheet' type='text/css' href='css/CSS.css'>
            <div class='container-main'>
            <nav>
            <a href='#' class='logo'>
               <img src='../Image/Logo.png' alt='Fitness Center Logo'>
            </a>
            </nav>
            <div class='sign-form-box-wl'>
            <h1>Username is not Available!</h1>
            
            <div class='btn-field'>
            <button type='button' id='backBtn'><a href='sign-up.html'>Back</a></button>
            </div>
            </div>
            </div>";
}

$conn->close();
?>
