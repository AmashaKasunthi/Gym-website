<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <meta name="viewpoint" content="width=device-width", initial-scale="1.0">
        <title>FitZone Fitness Admin</title>
        <!-- css file connecter-->
        <link rel="stylesheet" href="adminCSS/adminCSS.css">

        <!-- fonts connecter-->
        <style>
           /* @import url('https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap');*/
            /*@import url('https://fonts.googleapis.com/css2?family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&family=Rubik:ital,wght@0,300..900;1,300..900&display=swap');*/
            </style>

            <!--font awesome icon connector-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    </head>
<body>
        <header class="header">
            <div class="logo">
            <a href="">FITZONE FITNESS | ADMINISTRATION</a>
                <div class="search-box">
                    <input type="text" placeholder="search here">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>

            </div>

            <div class="header-icons">
                <i class="fa-solid fa-bell"></i>
                <div class="account">
                    <img src="../../Image/adminProPic.jpg" alt="User Picture">
                    <h4>Admin</h4>
                </div>
            </div>
        </header>
        <div class="container">
            <nav>
                <div class="side-navbar">
                    <span>Main Menu</span>
                    <a href="adminHomepg.php">Staff</a>
                    <a href="customerpg.php">Customers</a>
                    <a href="adminQueries.php" class="active">Queries</a>
                    <a href="adminAppointments.php">Appoinments</a>
                    <a href="programs.php">Program Registrations</a>

                    <div class="links">
                        <span>Quick Links</span>
                        <a href="../Home.html">Go To FFC Website</a>
                        <a href="loginAdmin.html">Logout</a>
                    </div>
                </div>
            </nav>

            <div class="main-body">
                <h2>DASHBOARD</h2>
                <div class="display">
                    <h1>Welcome to FitZone Management</h1>
                    <span>Administration & Website Management</span>
                    

                </div>

                <div class="display-tbl">
                    <div class="list">
                        <div class="row">
                            <h4>Queries</h4>
                        </div>


                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Query</th>
                                </tr>
                                <tbody>
                                    <?php
                                    $server = "localhost";
                                    $username = "root";
                                    $password = "";
                                    $databse = "fitzone_gym";
                    
                                    //creating connection
                                    $conn = new mysqli ($server,$username,$password,$databse);
                    
                                    //checking connection
                                    if($conn->connect_error){
                                        die("Connection Failed: " .$conn->connect_error);
                                    }

                                    //read all rows from the db
                                    $sql = "SELECT * FROM queries";
                                    $result = $conn->query($sql);

                                    if (!$result){
                                    die("Invalid query: " .$conn->connect_error);
                                    }


                                    //read data of each row
                                    while($row = $result->fetch_assoc()){
                                        echo "<tr>
                                                <td>" .$row["name"] ."</td>
                                                <td>" .$row["email"] ."</td>
                                                <td>" .$row["query"] ."</td>
                                                

                                            </tr>";
                                    }

                                    ?>
                                </tbody>
                            </thead>
                        </table>
                    </div>

                </div>

            </div>

        </div>
        <script>
    document.querySelector("form").addEventListener("submit", function(event) {
        const submitButton = event.target.querySelector("button[type='submit']");
        submitButton.disabled = true;
        submitButton.innerText = "Submitting...";
    });
</script>

    </body>
</html>
