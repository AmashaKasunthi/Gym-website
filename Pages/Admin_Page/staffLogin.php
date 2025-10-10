<?php
// Start the session to manage user authentication state
session_start();

// Database connection details
$server = "localhost";
$username = "root";
$password = "";
$databse = "fitzone_gym";

// Establish a connection to the database
$conn = new mysqli ($server,$username,$password,$databse);

// Check if there was an error connecting to the database
if($conn->connect_error){
    die("Connection Failed: " .$conn->connect_error);
}


// Check if the 'username' and 'password' are posted from the login form
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

// Query the database to find the user with the entered username
    $sql = "SELECT username, password FROM stafflog WHERE username='$username'";
    $result = $conn->query($sql);

// Check if any record is found for the entered username
if($result->num_rows > 0){

 // Fetch the user record
    $row = $result->fetch_assoc();

 // Compare the entered password with the stored password in the database
    if($password == $row['password']){
        $_SESSION['username'] = $row['username'];
        $_SESSION['password'] = $row['password'];
        // Redirect to dashboard
        header("Location: staffHomepg.php");
        exit();
    }else{
// If the password doesn't match, show an error message and a "Back" button
        echo "<link rel='stylesheet' type='text/css' href='adminCSS/CSS.css'>
            <div class='container-main'>
            <nav>
            <a href='#' class='logo'>
                <img src='../../Image/Logo.png' alt='Fitness Center Logo'>
            </a>
            <div class='navbar'>
                
            </div>
            </nav>
            <div class='sign-form-box-wl'>
            <h1>Incorrect Password! Try Again</h1>
            
            <div class='btn-field'>
            <button type='button' id='backBtn'><a href='loginStaff.html'>Back</a></button>
            </div>
            </div>
            </div>";
    }
}else{
 // If no user record is found with the entered username, display an error message
    echo "<link rel='stylesheet' type='text/css' href='adminCSS/CSS.css'>
            <div class='container-main'>
            <nav>
            <a href='#' class='logo'>
                <img src='../../Image/Logo.png' alt='Fitness Center Logo'>
            </a>
            <div class='navbar'>
                
            </div>
            </nav>
            <div class='sign-form-box-wl'>
            <h1>User Not Found! Please Make an Account!</h1>
            
            <div class='btn-field'>
            <button type='submit' id='signupBtn'><a href='loginStaff.html'>Back</a></button>
            </div>
            </div>
            </div>";
}
}else{
  // If the 'username' or 'password' POST data is not available, show a disabled sign-in button
    echo "<div class='btn-field'>
        <button type='button' id='signinBtn' class='disable'>Sign-in</button>
        </div>";
}
// Close the database connection
$conn->close();
?>
