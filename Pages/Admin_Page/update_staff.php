<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "fitzone_gym";

$conn = new mysqli($server, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$row = [];

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Fetch staff data
    $stmt = $conn->prepare("SELECT * FROM staff WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Staff found
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // If form submitted
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $usernameStaff = $_POST['usernameStaff'];
            $passwordStaff = $_POST['passwordStaff'];
            $address = $_POST['address'];
            $phone_num = $_POST['phone_num'];
            $position = $_POST['position'];

            // Update staff data securely
            $updateStmt = $conn->prepare("UPDATE staff SET name = ?, email = ?, usernameStaff = ?, passwordStaff = ?, address = ?, phone_num = ?, position = ? WHERE id = ?");
            $updateStmt->bind_param("sssssssi", $name, $email, $usernameStaff, $passwordStaff, $address, $phone_num, $position, $id);

            if ($updateStmt->execute()) {
                header("Location: adminHomepg.php?success=1");
                exit;
            } else {
                echo "Error updating record: " . $updateStmt->error;
            }
        }
    } else {
        echo "No record found for the provided ID.";
    }
} else {
    echo "No ID provided.";
}
?>

<!-- HTML FORM -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="adminCSS/adminCSS.css">
    <title>Update Staff</title>
</head>
<body>

<div class="update-col">
    <h2>Update Staff Information</h2>

    <a href="adminHomepg.php" class="close-btn">&times;</a>

    <form method="POST" action="" class="update-form">
        <label for="name">Name: </label>
        <input type="text" name="name" value="<?php echo isset($row['name']) ? htmlspecialchars($row['name']) : ''; ?>" required><br>

        <label for="email">Email: </label>
        <input type="email" name="email" value="<?php echo isset($row['email']) ? htmlspecialchars($row['email']) : ''; ?>" required><br>

        <label for="usernameStaff">Username: </label>
        <input type="text" name="usernameStaff" value="<?php echo isset($row['usernameStaff']) ? htmlspecialchars($row['usernameStaff']) : ''; ?>" required><br>

        <label for="passwordStaff">Password: </label>
        <input type="password" name="passwordStaff" value="<?php echo isset($row['passwordStaff']) ? htmlspecialchars($row['passwordStaff']) : ''; ?>" required><br>

        <label for="address">Address: </label>
        <input type="text" name="address" value="<?php echo isset($row['address']) ? htmlspecialchars($row['address']) : ''; ?>" required><br>

        <label for="phone_num">Phone Number: </label>
        <input type="text" name="phone_num" value="<?php echo isset($row['phone_num']) ? htmlspecialchars($row['phone_num']) : ''; ?>" required><br>

        <label for="position">Post: </label>
        <select name="position" id="position" required>
            <option value="">Select Post</option>
            <option value="Gym Trainer" <?php echo (isset($row['position']) && $row['position'] == 'Gym Trainer') ? 'selected' : ''; ?>>Gym Trainer</option>
            <option value="Yoga Coach" <?php echo (isset($row['position']) && $row['position'] == 'Yoga Coach') ? 'selected' : ''; ?>>Yoga Coach</option>
            <option value="Zumba Coach" <?php echo (isset($row['position']) && $row['position'] == 'Zumba Coach') ? 'selected' : ''; ?>>Zumba Coach</option>
            <option value="Assistant" <?php echo (isset($row['position']) && $row['position'] == 'Assistant') ? 'selected' : ''; ?>>Assistant</option>
            <option value="Cleaner" <?php echo (isset($row['position']) && $row['position'] == 'Cleaner') ? 'selected' : ''; ?>>Cleaner</option>
        </select>

        <button type="submit" name="update" class="updateBTN">Update</button>
    </form>
</div>

</body>
</html>
