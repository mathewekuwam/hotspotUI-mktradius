<?php
session_start();

// Load dependencies and environment variables
require __DIR__ . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Database connection
include 'config.php';

// Initialize session variable for 'mac' if provided
if (isset($_SESSION['mac']) || isset($_POST['mac'])) {
    $_SESSION['mac'] = $_SESSION['mac'] ?? $_POST['mac'];

    // Checking DB to see if user exists or not
    mysqli_report(MYSQLI_REPORT_OFF);
    $result = mysqli_query($con, "SELECT * FROM `$table_name_users` WHERE mac='{$_SESSION['mac']}'");



    if ($result->num_rows >= 1) {
        $row = mysqli_fetch_array($result);

        mysqli_close($con);

        // User exists
        $_SESSION["user_type"] = "repeat";
    } else {
        mysqli_close($con);

        // User does not exist
        $_SESSION["user_type"] = "new";
    }
} else {
    // Clear session variables if 'mac' is not provided
    unset($_SESSION['mac']);
    unset($_SESSION['user_type']);
}
?>
