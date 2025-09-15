<?php
session_start();


// Check if the form has been submitted via POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and store the data in the session
    $_SESSION["mac"] = isset($_POST['mac']) ? $_POST['mac'] : '';
    $_SESSION["ip"] = isset($_POST['ip']) ? $_POST['ip'] : '';
    $_SESSION["link-login"] = isset($_POST['link-login']) ? $_POST['link-login'] : '';
    $_SESSION["link-login-only"] = isset($_POST['link-login-only']) ? $_POST['link-login-only'] : '';

    // Redirect to connect.php after storing session data
    // header("Location: connect.php");
    // exit(); // Ensure no further code is executed
}

// <!-- If the form is not submitted, no need to display anything -->






// Load dependencies and environment variables
require __DIR__ . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Database connection
include 'config.php';

// Validate session or POST phone number
if (isset($_SESSION['phone_number']) || isset($_POST['phone_number'])) {
    $phone_number = $_SESSION['phone_number'] ?? $_POST['phone_number'];

    // Verify the phone number exists in the database
    $stmt = $con->prepare("SELECT balance ,phone_number FROM `$table_name_users` WHERE phone_number = ?");
    $stmt->bind_param("s", $phone_number);
    $stmt->execute();
    $result = $stmt->get_result();  

    if ($result->num_rows > 0) {



         $row = $result->fetch_assoc();
        // If phone number is valid, keep it in the session
        $_SESSION['phone_number'] = $phone_number;
        $balance = $row['balance'];

      
    } else {

        // If phone number is not found, unset the session
        unset($_SESSION['phone_number']);
    }
    $stmt->close();
} else {
    // If no session or POST, ensure no session phone number exists
    unset($_SESSION['phone_number']);
}




