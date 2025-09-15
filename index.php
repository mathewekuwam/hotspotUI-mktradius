<?php
require 'header.php';
include 'config.php';

// Fetch available data plans from the database
mysqli_report(MYSQLI_REPORT_OFF);
$query = "SELECT * FROM `$table_name_data_plans`"; 
$result = mysqli_query($con, $query);


// Store plan data in session if the "Buy" button is clicked
if (isset($_POST['submit'])) {
    $_SESSION['selected_plan'] = [
        'id' => $_POST['plan_id'],
        'name' => $_POST['plan_name'],
        'price' => $_POST['plan_price'],
        'data_limit' => $_POST['plan_data_limit'],
        'duration' => $_POST['plan_duration'],
    ];

    // Redirect to plan.php
    header('Location: plan.php');
    exit;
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

        <div class="row mb-2">
    <div class="col-xl-12">
        <div class="card h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col mb-3">
                        <div class="col-auto">
                            <div class="mt-2">
                                <!-- Optional Dashboard Button -->
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




    <a href="add.php" class="link-custom">
        <div class="row mb-2">
            <div class="col-xl-12">
                <div class="h-100">
                    <div class="card-body">
                        <div class="progress rounded-pill progress-custom">
                            <div class="progress-bar" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                                80%
                            </div>
                        </div>
                        <p class="card-text text-xs text-left mt-1">Click to activate.</p>
                    </div>
                </div>
            </div>
        </div>
    </a>
    



<?php if (isset($_SESSION['phone_number'])): ?>
    <a href="connect.php" class="link-custom">
        <div class="row mb-2">
            <div class="col-xl-12">
                <div class="h-100">
                    <div class="card-body">
                        <div class="progress rounded-pill progress-custom">
                            <div class="progress-bar" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                                80%
                            </div>
                        </div>
                        <p class="card-text text-xs text-left mt-1">Click to activate.</p>
                    </div>
                </div>
            </div>
        </div>
    </a>
<?php endif; ?>







        <div class="container-fluid" id="container-wrapper">
          <div class="row mb-3">


          <?php
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Fetching the data from the table columns
        $plan_id = $row['id']; // Assuming there's an 'id' column in the table
        $plan_name = $row['name'];
        $plan_price = $row['price'];
        $plan_data_limit = $row['data_limit'];
        $plan_duration = $row['duration'];
?>
    <!-- Start of Card -->
    <div class="col-xl-12 mb-1">
        <div class="card h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <a class="link-custom" href="">
                        <div class="col-auto">
                            <div class="mt-1">
                                <div class="h6 text-xs font-weight-bold mb-1"><?php echo htmlspecialchars($plan_name) . ' @ KES ' . htmlspecialchars($plan_price); ?></div>
                                <div class="h6 mb-0 text-xs-800"><?php echo htmlspecialchars($plan_duration); ?></div>
                            </div>
                        </div>
                    </a>
                    <div class="col-auto ml-auto">
                        <div class="mt-1">
                            <!-- The form is wrapped around the button to submit via POST -->
                            <form method="POST" action="index.php">
                                <!-- Hidden inputs to pass plan data to session -->
                                <input type="hidden" name="plan_id" value="<?php echo $plan_id; ?>" />
                                <input type="hidden" name="plan_name" value="<?php echo htmlspecialchars($plan_name); ?>" />
                                <input type="hidden" name="plan_price" value="<?php echo htmlspecialchars($plan_price); ?>" />
                                <input type="hidden" name="plan_data_limit" value="<?php echo htmlspecialchars($plan_data_limit); ?>" />
                                <input type="hidden" name="plan_duration" value="<?php echo htmlspecialchars($plan_duration); ?>" />
                                <!-- Submit button -->
                                <button name="submit" class="btn btn-block bg-card text-uppercase text-white">Buy</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End of Card -->
<?php
    }
} else {
    echo "No available data plans found.";
}
?>

          </div>
        </div>

        <!-- Logout Modal -->
        <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabelLogout">Ohh No!</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <p>Are you sure you want to logout?</p>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline bg-card text-white" data-dismiss="modal">Cancel</button>
                <a href="index.php" class="btn btn-outline bg-card text-white">Logout</a>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Footer -->
      <footer class="sticky-footer bg-white">
        <div class="my-auto">
          <div class="text-center my-auto">
            <span class="h5">For any help contact:
              <b><a class="text-decoration-none text-green" href="tel:+254758507879" target="_blank">0758507879</a></b>
            </span>
          </div>
        </div>
      </footer>

    </div>
  </div>

  <!-- WhatsApp Icon -->
  <a href="https://wa.me/+1234567890" class="whatsapp-icon" target="_blank">
    <i class="fab fa-whatsapp"></i>
  </a>

  <!-- Script -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="js/ruang-admin.min.js"></script>
  <script src="vendor/chart.js/Chart.min.js"></script>
  <script src="js/demo/chart-area-demo.js"></script>  

</body>
</html>

