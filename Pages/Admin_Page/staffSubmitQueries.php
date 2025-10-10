<?php

$server = "localhost";
$username = "root";
$password = "";
$databse = "fitzone_gym";

$conn = new mysqli ($server,$username,$password,$databse);

if($conn->connect_error){
    die("Connection Failed: " .$conn->connect_error);
}

$emailTo = $_POST['emailTo'];
$emailFrom = $_POST['emailFrom'];
$message = $_POST['message'];

$sql = "INSERT INTO respond_queries (emailTo, emailFrom, message) VALUES ('$emailTo', '$emailFrom', '$message')";




if ($conn->query($sql) === TRUE) {
    // Success: show the success message
    echo "<script>
            alert('Message sent successfully!');
            window.location.href = 'staffHomepg.php'; // Redirect to staffHomepg.php after clicking OK
          </script>";
} else {
    // Failure: show an error message
    echo "<script>
            alert('An error occurred! Please try again!');
          </script>";
}
$conn->close();

?>
