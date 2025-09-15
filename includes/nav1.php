<nav class="navbar navbar-expand topbar mb-0 static-top">
    <ul class="navbar-nav">
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle nav-link-custom" href="index.php" id="userDropdown" role="button">
                <img class="favicon" src="images/default-favicon.png">
                <span class="ml-2 d-lg-inline text-white">
                    <button name="DASHBOARD" class="btn btn-block text-white no-hover">Dashboard </button>
                </span>
            </a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <div class="topbar-divider d-none d-sm-block"></div>
        
        <!-- Login Link -->
        <li class="nav-item">
            <a class="nav-link text-white" href="login.php">
                <span class="ml-2 d-lg-inline">Login</span>
            </a>
        </li>

        <!-- User Info and Logout -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="ml-2 d-lg-inline text-white ">
                    +254 712 345 678 (Balance: KES 500)
                </span>
            </a>

            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="javascript:void(0);" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a>
            </div>
        </li>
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

<div class="row mb-4">
  <div class="col-xl-12">
    <div class="card h-100">
      <div class="card-body">
        <div class="row align-items-center">
          <!-- Left-aligned section -->
          <a href="" class="link-custom"> 
          <div class="col-auto">
            <div class="mt-1">
              <div class="h6 text-xs font-weight-bold  mb-1">Purchase 10 GB</div>
              <div class="h6 mb-0 font-weight-bold text-xs-800">@ KES 1000</div>
            </div>
          </div>
          </a>

          <!-- Right-aligned section -->
          <div class="col-auto ml-auto">
            <div class="mt-1">
              <form id="purchaseForm" method="post">
                <input type="hidden" name="phone_number" value="PhoneNumberValue">
                <input type="hidden" name="balance" value="BalanceValue">
                <input type="hidden" name="package_id" value="PackageIDValue">
                <!-- Additional input fields here if needed -->
                <button type="submit" class="btn btn-block  text-white text-uppercase bg-card">Buy Now</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<a href="YOUR_LINK_HERE" class="link-custom" >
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
