<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FitZone Fitness Admin</title>
        <!-- CSS file connection -->
        <link rel="stylesheet" href="adminCSS/adminCSS.css">

        <!-- Fonts connection -->
        <style>
           /* @import url('https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap');*/
            /*@import url('https://fonts.googleapis.com/css2?family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&family=Rubik:ital,wght@0,300..900;1,300..900&display=swap');*/
        </style>

        <!-- Font Awesome icon connection -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    </head>
    <body>
        <header class="header">
            <div class="logo">
                <a href="">FITZONE FITNESS | MANAGEMENT</a>
                <div class="search-box">
                    <input type="text" placeholder="search here">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
            </div>

            <div class="header-icons">
                <i class="fa-solid fa-bell"></i>
                <div class="account">
                    <img src="../../Image/adminProPic.jpg" alt="User Picture">
                    <h4>
                    <?php
                    session_start();
                    // Check if the user is logged in
                    if (isset($_SESSION['username'])) {
                        // Display the username
                        echo $_SESSION['username'];
                    } else {
                        echo "Guest";
                    }
                    ?>      
                    </h4>
                </div>
            </div>
        </header>
        <div class="container">
            <nav>
                <div class="side-navbar">
                    <span>Main Menu</span>
                    <a href="staffHomepg.php">Queries</a>
                    <a href="FAppointments.php">Appointments</a>
                    <a href="Member.php" class="active">Member</a>

                    <div class="links">
                        <span>Quick Links</span>
                        <a href="../Home.html">Go To FFC Website</a>
                        <a href="loginStaff.html">Logout</a>
                    </div>
                </div>
            </nav>

            <div class="main-body">
                <h2>DASHBOARD</h2>
                <div class="display">
                    <h1>Welcome to FitZone Management</h1>
                    <span>FitZone Staff Management</span>
                </div>

                <div class="display-tbl">
                    <div class="list">
                        <div class="row">
                            <h4>Member</h4>
                        </div>

                        <table>
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Password</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Height(cm)</th>
                                    <th>Weight(Kg)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $server = "localhost";
                                $username = "root";
                                $password = "";
                                $databse = "fitzone_gym";

                                // Creating connection
                                $conn = new mysqli($server, $username, $password, $databse);

                                // Checking connection
                                if($conn->connect_error){
                                    die("Connection Failed: " . $conn->connect_error);
                                }

                                // Read all rows from the db
                                $sql = "SELECT * FROM members";
                                $result = $conn->query($sql);

                                if (!$result){
                                    die("Invalid query: " . $conn->connect_error);
                                }

                                // Read data of each row
                                while($row = $result->fetch_assoc()){
                                    echo "<tr>
                                            <td>" . htmlspecialchars($row["id"]) . "</td>
                                            <td>" . htmlspecialchars($row["name"]) . "</td>
                                            <td>" . htmlspecialchars($row["email"]) . "</td>
                                            <td>" . htmlspecialchars($row["password"]) . "</td>
                                            <td>" . htmlspecialchars($row["phone"]) . "</td>
                                            <td>" . htmlspecialchars($row["address"]) . "</td>
                                            <td>" . htmlspecialchars($row["height(cm)"]) . "</td>
                                            <td>" . htmlspecialchars($row["weight(Kg)"]) . "</td>
                                        </tr>";
                                }

                                // Close the database connection
                                $conn->close();
                                ?>
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

        </div>
    </body>
</html>
