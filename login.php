<?php

require 'header.php';
include 'config.php';

$_SESSION["mac"] = $_POST['mac'];
$_SESSION["ip"] = $_POST['ip'];
$_SESSION["link-login"] = $_POST['link-login'];
$_SESSION["link-login-only"] = $_POST['link-login-only'];




// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['phone_number'] = $_POST['phone_number'] ?? '';
    $_SESSION['password'] = $_POST['password'] ?? '';

    $phone_number = $_SESSION['phone_number'];
    $password = $_SESSION['password'];


    // Validate input
    if (empty($phone_number) || empty($password)) {
        $error_message = 'Please enter both phone number and password.';
    } else {
        // Prepare and execute query to fetch user by phone number
        $stmt = $con->prepare("SELECT id, username, password_hash FROM `$table_name_users` WHERE phone_number = ?");
        $stmt->bind_param("s", $phone_number);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Fetch user data
            $user = $result->fetch_assoc();

            // Verify the password
            if (password_verify($password, $user['password_hash'])) {
                // If the password is correct, set session variables
                // $_SESSION['user_type'] = 'repeat';
                // $_SESSION['username'] = $user['username']; // Optionally store username or other details

                // If the password is correct, start session and set session variables
                $_SESSION['phone_number'] = $phone_number;
                // $_SESSION['username'] = $user['username']; // Optionally store username or other details


                // Close database connection
                mysqli_close($con);

                // Redirect to dashboard or homepage
                header('Location: index.php'); // Change to your dashboard or homepage
                exit;
            } else {
                // Incorrect password
                $error_message = 'Invalid phone number or password.';
            }
        } else {
            // User not found
            $error_message = 'Invalid phone number or password.';
        }
    }

    // Close database connection
    mysqli_close($con);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="keywords" content="">

    <title>spook-portal | Hotspot</title>
    <link href="images/default-favicon.png" rel="icon">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="css/ruang-admin.min.css" rel="stylesheet">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <?php if (!empty($error_message)): ?>
            <p class="error"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>
        <form action="login.php" method="POST">
            <label for="phone_number">Phone Number:</label>
            <input type="text" id="phone_number" name="phone_number" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>

