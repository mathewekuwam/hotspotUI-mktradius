<?php
// Start the session
session_start();

// Check if the required session variables are set
if (!isset($_SESSION["mac"]) || !isset($_SESSION["ip"]) || !isset($_SESSION["link-login"]) || !isset($_SESSION["link-login-only"])) {
    // If session data is missing, redirect back to index.php
    header("Location: index.php");
    exit();
}

// Retrieve session data
$mac = $_SESSION["mac"];
$ip = $_SESSION["ip"];
$link_login = $_SESSION["link-login"];
$link_login_only = $_SESSION["link-login-only"];
$linkorig = "https://www.google.com";
$username = "admin"; 

?>
<!DOCTYPE HTML>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo htmlspecialchars("WiFi Network"); ?> WiFi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
    <link rel="stylesheet" href="assets/styles/bulma.min.css"/>
    <link rel="stylesheet" href="vendor/fortawesome/font-awesome/css/all.css"/>
    <link rel="icon" type="image/png" href="assets/images/favicomatic/favicon-32x32.png" sizes="32x32"/>
    <link rel="icon" type="image/png" href="assets/images/favicomatic/favicon-16x16.png" sizes="16x16"/>
    <link rel="stylesheet" href="assets/styles/style.css"/>
</head>
<body>
<div class="page">
    <div class="head">
        <br>
        <figure id="logo">
            <img src="assets/images/logo.png" alt="WiFi Logo">
        </figure>
    </div>

    <div class="main">
        <section class="section">
            <div class="container">
                <div id="margin_zero" class="content has-text-centered is-size-6">Please wait, you are being</div>
                <div id="margin_zero" class="content has-text-centered is-size-6">authorized on the network</div>
            </div>
        </section>
    </div>
</div>

<script type="text/javascript">
    // Function to automatically submit the login form
    function doLogin() {
        document.sendin.username.value = document.login.username.value;
        document.sendin.password.value = hexMD5('\011\373\054\364\002\233\266\263\270\373\173\323\234\313\365\337\356');
        document.sendin.submit();
        return false;
    }
</script>

<script type="text/javascript">
    // Auto-submit the form after 2.5 seconds
    function formAutoSubmit() {
        var frm = document.getElementById("login");
        document.getElementById("login").submit();
        frm.submit();
    }

    window.onload = setTimeout(formAutoSubmit, 2500);
</script>

<!-- Login form -->
<form id="login" method="post" action="<?php echo $link_login_only; ?>" onSubmit="return doLogin()">
    <input name="dst" type="hidden" value="<?php echo $linkorig; ?>" />
    <input name="popup" type="hidden" value="true" />
    <input name="username" type="hidden" value="<?php echo $username; ?>"/>
    <input name="password" type="hidden"/>
</form>

</body>
</html>
