<?php
require_once 'routerAPI.php'; // Ensure the RouterosAPI class is in the same directory

$api = new RouterosAPI();
$api->debug = false; // Set to true for debugging output

// Define router connection details
$router_ip = '172.168.3.1'; // Replace with your MikroTik router's IP address
$router_user = 'admin'; // Replace with your MikroTik admin username
$router_password = '1234'; // Replace with your MikroTik admin password

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve user input from AJAX request
    $input = json_decode(file_get_contents('php://input'), true);
    $username = $input['username'] ?? '';
    $password = $input['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(["success" => false, "message" => "Both username and password are required."]);
        exit;
    }

    // Attempt to connect to the router
    if ($api->connect($router_ip, $router_user, $router_password)) {
        // Add the Hotspot user
        $api->write('/ip/hotspot/user/add', false);
        $api->write('=name=' . $username, false);
        $api->write('=password=' . $password);

        $response = $api->read();

        if (isset($response[0]['!trap'])) {
            echo json_encode(["success" => false, "message" => $response[0]['!trap'][0]['message']]);
        } else {
            // Assign IP address and connect the user
            $api->write('/ip/hotspot/active/login', false);
            $api->write('=user=' . $username, false);
            $api->write('=password=' . $password);

            $connectResponse = $api->read();

            if (isset($connectResponse[0]['!trap'])) {
                echo json_encode(["success" => false, "message" => "User added, but failed to connect: " . $connectResponse[0]['!trap'][0]['message']]);
            } else {
                echo json_encode(["success" => true, "message" => "Hotspot user '$username' added and connected successfully."]);
            }
        }

        $api->disconnect();
    } else {
        echo json_encode(["success" => false, "message" => "Failed to connect to the MikroTik router."]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add and Connect Hotspot User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        button {
            background-color: #007BFF;
            color: #fff;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .message {
            margin-top: 20px;
            padding: 10px;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
    </style>
    <script>
        function generateCredentials() {
            const username = Math.random().toString(36).substring(2, 8);
            const password = Math.random().toString(36).substring(2, 10);
            return { username, password };
        }

        async function addHotspotUser() {
            const { username, password } = generateCredentials();

            try {
                const response = await fetch('', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });

                const result = await response.json();

                const messageDiv = document.getElementById('message');
                messageDiv.textContent = result.message;
                messageDiv.className = 'message ' + (result.success ? 'success' : '');
            } catch (error) {
                console.error('Error:', error);
                const messageDiv = document.getElementById('message');
                messageDiv.textContent = 'An error occurred while adding the user.';
                messageDiv.className = 'message';
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>Add and Connect Hotspot User</h1>
        <button onclick="addHotspotUser()">Generate and Add User</button>
        <div id="message" class="message"></div>
    </div>
</body>
</html>
