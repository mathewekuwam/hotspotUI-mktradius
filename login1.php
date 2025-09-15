

<?php

require 'includes/head.php';
include 'includes/config.php';

$_SESSION["mac"] = $_POST['mac'];
$_SESSION["ip"] = $_POST['ip'];
$_SESSION["link-login"] = $_POST['link-login'];
$_SESSION["link-login-only"] = $_POST['link-login-only'];

$_SESSION["user_type"] = "new";

# Checking DB to see if user exists or not.
mysqli_report(MYSQLI_REPORT_OFF);
$result = mysqli_query($con, "SELECT * FROM `$table_name` WHERE mac='$_SESSION[mac]'");

if ($result->num_rows >= 1) {
    $row = mysqli_fetch_array($result);

    mysqli_close($con);

    $_SESSION["user_type"] = "repeat";
    header("Location: welcome.php");
    exit;
} else {
    mysqli_close($con);
}

?>




<!DOCTYPE html>
<html lang="en">

<?php include('includes/header.php');?>

<body id="page-top">
  <div id="wrapper">
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        
        
        <div class="container-fluid" id="container-wrapper">



        	  <div class="container-login">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-12 col-md-9">
                <div class="card shadow-sm my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="login-form">
                                    <div class="text-center">
                                        <!-- Replace "Login" text with the logo image -->
                                        <img src="images/default-favicon.png" alt="Logo" class="img-fluid mb-4" style="max-height:52px ;">


                                    </div>
                                

                                    <form role="form" method="post" enctype="multipart/form-data" class="form-horizontal" onsubmit="return validatePhoneNumber()">
    <div class="form-group">
        <label for="phone_number">Phone:</label>
        <input type="tel" class="form-control" name="phone_number" id="phone_number" placeholder="Enter your phone number" required>
    </div>
    <p style="color:green;">Safaricom line only, for now.</p>
     <?php
                                        // Check if there are errors to display
                                        if (isset($error_message) && !empty($error_message)) {
                                            echo '<div class="alert alert-danger" role="alert">' . htmlspecialchars($error_message) . '</div>'; 
                                        }
                                        ?>
    <div class="form-row mt-1">
        <div class="col">
            <button name="login" type="submit" style="background-color:green;color: white;" class="btn btn-block">ALREADY HAVE PIN</button>
        </div>
        <div class="col">
            <button name="new_here" type="submit" style="background-color:green;color: white;" class="btn btn-block">NEW HERE</button>
        </div>
    </div>
    <div class="text-center mt-4 font-weight-light">
        <a href="tel:0758507879" style="color:green;" class="">
            For any help contact: 0758507879
        </a>
    </div>
    <hr>
</form>

<script>
    function validatePhoneNumber() {
        var phoneNumberInput = document.getElementById('phone_number').value;

        if (phoneNumberInput.startsWith('07') || phoneNumberInput.startsWith('01')) {
            if (phoneNumberInput.length === 10 || phoneNumberInput.length === 12) {
                return true; // Form will submit
            } else {
                alert('Phone number must be 10 digits when starting with 07 or 12 digits when starting with 01');
                return false; // Form will not submit
            }
        } else if (phoneNumberInput.startsWith('254')) {
            // Here you can add further validations for the international format
            return true; // For example, assume international format is always correct
        } else {
            alert('Phone number must start with 07, 01, or +254');
            return false; // Form will not submit
        }
    }
</script>



                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>





          


        </div>
     
        
        <!---Container Fluid-->
      </div>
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
