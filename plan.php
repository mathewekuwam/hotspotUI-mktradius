<?php
require 'header.php';
include 'config.php';

// Fetch available data plans from the database
mysqli_report(MYSQLI_REPORT_OFF);
$query = "SELECT * FROM `$table_name_data_plans`"; 
$result = mysqli_query($con, $query);



// Check if the session contains the selected plan data
if (isset($_SESSION['selected_plan'])) {
    $plan = $_SESSION['selected_plan'];
    // You can now access $plan['name'], $plan['price'], $plan['data_limit'], etc.
} else {
    // Redirect back if no plan is selected
    header('Location: index.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_now'])) {
    $phone_number = $_SESSION['phone_number'];
    $selected_plan_id = $plan['id'];
    $plan_price = $plan['price'];

    // Check user's balance
    $stmt = $con->prepare("SELECT id, balance FROM $table_name_users WHERE phone_number = ?");
    $stmt->bind_param("s", $phone_number);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_id = $user['id'];
        $user_balance = $user['balance'];

        if ($user_balance >= $plan_price) {
            // Deduct plan price from user balance
            $new_balance = $user_balance - $plan_price;
            $update_stmt = $con->prepare("UPDATE $table_name_users SET balance = ? WHERE phone_number = ?");
            $update_stmt->bind_param("ds", $new_balance, $phone_number);

            if ($update_stmt->execute()) {
                // Calculate expiry date (e.g., add 30 days for simplicity)
                // $purchase_date = date('Y-m-d H:i:s');
                $expiry_date = date('Y-m-d H:i:s', strtotime('+30 days'));

                // Log the purchase in the purchases table
                $purchase_stmt = $con->prepare("INSERT INTO $table_name_purchases (user_id, plan_id, expiry_date) VALUES (?, ?, ?)");
                $purchase_stmt->bind_param("iis", $user_id, $selected_plan_id, $expiry_date);

                if ($purchase_stmt->execute()) {
                    $success_message = "Plan purchased successfully!";

                    // Redirect back if Plan purchased successfully!
                    header('Location: thanks.php');
                    exit;
                } else {
                    $error_message = "Failed to log the purchase. Please try again.";
                }
                $purchase_stmt->close();
            } else {
                $error_message = "Failed to update balance. Please try again.";
            }
            $update_stmt->close();
        } else {
            $error_message = "Insufficient balance to purchase this plan.";
        }
    } else {
        $error_message = "User not found.";
                    // Redirect to login.php
        header('Location: login.php');
    }
    $stmt->close();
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
  
  <title> spook-portal | Hotspot</title>
  <link href="images/default-favicon.png" rel="icon">
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="css/ruang-admin.min.css" rel="stylesheet">
  <link href="css/bootstrap.css" rel="stylesheet">
  <link href="css/custom.css" rel="stylesheet">
</head>


<body id="page-top">
  <div id="wrapper">
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">


           <nav class="navbar navbar-expand topbar mb-0 static-top">
    <ul class="navbar-nav">
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle nav-link-custom" href="index.php" id="userDropdown" role="button">
                <img class="favicon" src="images/default-favicon.png">
                <span class="ml-2 d-lg-inline text-white">
                    <button name="DASHBOARD" class="btn btn-block text-white no-hover">Dashboard</button>
                </span>
            </a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <div class="topbar-divider d-none d-sm-block"></div>
        <?php if (isset($_SESSION['phone_number'])): ?>
            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              

                       
                                      <span class="ml-2 text-white text-wrap">
                        <?php echo htmlspecialchars($_SESSION['phone_number']); ?>
                        (Balance: KES <?php echo number_format($balance, 2); ?>)
                    </span>


                </a>
                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="javascript:void(0);" data-toggle="modal" data-target="#logoutModal">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                    </a>
                </div>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link text-white" href="login.php">
                    <span class="ml-2 d-lg-inline">Login</span>
                </a>
            </li>
        <?php endif; ?>
    </ul>
</nav>





        <!-- Display the selected plan -->
        <div class="row mb-2">
          <div class="col-xl-12">
            <div class="card h-100">
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col">
                    <div class="h6 text-xs font-weight-bold mb-1">
                      <?php echo htmlspecialchars($plan['name']) . ' @ KES ' . htmlspecialchars($plan['price']); ?>
                    </div>
                    <div class="h6 mb-0 text-xs-800">
                      <?php echo htmlspecialchars($plan['duration']); ?>
                    </div>
                  </div>
                  <div class="col-auto">
                    <form method="POST" action="">
                      <button type="submit" name="buy_now" class="btn btn-block bg-card text-uppercase text-white">Buy Now</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <?php if (isset($success_message)): ?>
          <div class="alert alert-success"> <?php echo $success_message; ?> </div>
        <?php elseif (isset($error_message)): ?>
          <div class="alert alert-danger"> <?php echo $error_message; ?> </div>
        <?php endif; ?>

            

        <div class="container-fluid" id="container-wrapper">

          <div class="row mb-3 d-flex flex-wrap">
            <!-- Card 1: Offers -->
            <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 my-4">
                <a href="plan.php" class="link-custom" >
                    <div class="h6 text-xs font-weight text">Special Offer</div>
                    <div  class="bg-card card h-100" >
                        <div class="card-body">
                            <div class="stack-top" >New</div>
                             <div class="mt-1">
                            <div class="row align-items-center ">
                                <div class="col">
                                    <div class="h6 text-xs  text">Get</div>
                                </div>
                            </div>
                            <div class="row align-items-center">
                                <div class="col">
                                    <div class="h6 text-xs font-weight-bold text">Ksh 150 (2 GB) bundles</div>
                                </div>
                            </div>
                            <div class="row align-items-center">
                                <div class="col">
                                    <div class="h6 text-xs text ">24 Hours </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa fa-3x text-success">🎁</i>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Card 2: Happy Labor Day -->
            <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 my-4">
                <a href="#" class="link-custom"  >
                    <div class="h6 text-xs font-weight text">Happy Labor Day</div>
                    <div class="card h-100 bg-card" >
                        <div class="card-body">
                            <div class="stack-top" >New</div>
                             <div class="mt-1">
                            <div class="row align-items-center">
                                <div class="col">
                                    <div class="h6 text-xs text ">Get Free</div>
                                </div>
                            </div>
                            <div class="row align-items-center">
                                <div class="col">
                                    <div class="h6 text-xs font-weight-bold text">Labor Day Bundles (5 GB)</div>
                                </div>
                            </div>
                            <div class="row align-items-center">
                                <div class="col">
                                    <div class="h6 text-xs text">12 Hours </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa fa-3x text-success">🎁</i>
                                </div>
                            </div>
                        </div>


                        </div>
                    </div>
                </a>
            </div>
          </div>




      <div class="row mb-3 align-items-stretch">
  <!-- Push STK Card -->
  <div class="col-xl-6 col-md-6 mb-4 d-flex">
    <form action="#" method="POST" class="w-100">
      <div class="card h-100 d-flex flex-column">
        <div class="card-body d-flex flex-column justify-content-between">
          <div class="card-deposit"> <!-- Adjust height as needed -->
            <div class="h6 font-weight-bold text-uppercase text-success mb-3">Push STK</div>
            <div class="form-group">
              <label for="phone">Phone:</label>
              <input type="number" class="form-control" name="phone" placeholder="Enter your phone number">
            </div>
            <div class="form-group">
              <label for="amount">Amount (KES):</label>
              <input type="number" class="form-control" name="amount" placeholder="Enter the amount">
            </div>
            <p class="small text-muted">If you don't get a request on your phone, kindly dial *234*1*6# to force a SIM update. For SIM cards older than 2 years, a SIM swap may be necessary.</p>
          </div>

          <button type="submit" name="deposit" value="Deposit" class="btn btn-success text-uppercase bg-card btn-block mt-3">Open M-PESA Menu</button>

        </div>
      </div>
    </form>
  </div>

  <!-- Direct Deposit Card -->
  <div class="col-xl-6 col-md-6 mb-4 d-flex">
    <div class="card h-100 w-100 d-flex flex-column">
      <div class="card-body d-flex flex-column justify-content-between">
        <div class="card-deposit">  <!-- Same height as the first card -->
          <div class="h6 font-weight-bold text-uppercase text-success mb-3">Direct Deposit</div>
          <ul class="mb-3">
            <li>Open M-PESA and select Lipa Na M-PESA.</li>
            <li>Select Pay Bill.</li>
            <li>Enter business number: 111111</li>
            <li>Account number: ME111</li>
            <li>Enter amount.</li>
            <li>Enter PIN.</li>
          </ul>
          <hr>
          <p class="small text-muted">No internet yet? Enter your M-PESA code below.</p>
          <div class="form-group">
            <label for="mpesa-code">Enter M-PESA Code:</label>
            <input type="text" class="form-control" id="mpesa-code" placeholder="Enter your M-PESA code" required>
          </div>
        </div>
        <button type="submit" class="btn btn-success text-uppercase bg-card btn-block mt-3">Confirm Token</button>
      </div>
    </div>
  </div>
</div>













          </div>
     
        <?php include('includes/modal.php');?>
        <!---Container Fluid-->
      </div>
      <!-- Footer -->
      <?php include('includes/footer.php');?>

      <!-- Footer -->
    </div>
  </div>

  <!-- WhatsApp Icon -->
  <a href="https://wa.me/+1234567890" class="whatsapp-icon" target="_blank">
    <i class="fab fa-whatsapp"></i>
  </a>

        <!-- Script -->
      <?php include('includes/script.php');?>

      <!-- Script -->



</body>

</html>
