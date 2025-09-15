<ul class="navbar-nav sidebar sidebar-light " id="accordionSidebar" style="background-color: green;" >

  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php"

   >
    <div class="sidebar-brand-icon">
      <img src="img/logo/travel.png"><!--logo added-->
    </div>
    <div class="sidebar-brand-text mx-3">Chakabay</div><!--add logo--->
  </a>
  <hr class="sidebar-divider my-0">
  <li class="nav-item active">
    <a class="nav-link" href="dashboard.php">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Dashboard</span></a>
    </li>
    <hr class="sidebar-divider">
    <div class="sidebar-heading">
      Features
    </div>

<li class="nav-item">
  <a class="nav-link collapsed" href="javascript:void(0);" id="toggleKenyaSafaris" aria-expanded="true" aria-controls="kenyaSafaris">
    <i class="fa fa-edit"></i>
<span style="font-weight: bold; color: black;"> package update </span>

  </a>

  <div id="kenyaSafaris" class="collapse" aria-labelledby="headingForm" data-parent="#accordionSidebar">
    <div class="bg-white py-2 collapse-inner rounded">
      <h6 class="collapse-header">Packages</h6>
    </div>
  </div>
</li>

<li class="nav-item">
  <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#shortStaySafaris" aria-expanded="true" aria-controls="shortStaySafaris">
    <i class="fab fa-fw fa-wpforms"></i>
    <span>Short Stay Safaris</span>
  </a>
  <div id="shortStaySafaris" class="collapse" aria-labelledby="headingForm" data-parent="#accordionSidebar">
    <div class="bg-white py-2 collapse-inner rounded">
      <h6 class="collapse-header">Packages</h6>
      <a class="collapse-item" href="createprogram.php">Create Program</a>
      <a class="collapse-item" href="createrates.php">Create Rates</a>
      <a class="collapse-item" href="createinclusiveexclusive.php">Create Inclusive/Exclusive</a>
      <a class="collapse-item" href="createmap.php">Create Map</a>
      <a class="collapse-item" href="manage_packages.php">Manage Packages-kenya</a>
      <a class="collapse-item" href="manage_packagestanzania.php">Manage Packages-tanzania</a>
    </div>
  </div>
</li>

<li class="nav-item">
  <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#mediumStaySafaris" aria-expanded="true" aria-controls="mediumStaySafaris">
    <i class="fab fa-fw fa-wpforms"></i>
    <span>Medium Stay Safaris</span>
  </a>
  <div id="mediumStaySafaris" class="collapse" aria-labelledby="headingForm" data-parent="#accordionSidebar">
    <div class="bg-white py-2 collapse-inner rounded">
      <h6 class ="collapse-header">Packages</h6>
      <a class="collapse-item" href="createprogram2.php">Create Program</a>
      <a class="collapse-item" href="createrates2.php">Create Rates</a>
      <a class="collapse-item" href="createinclusiveexclusive2.php">Create Inclusive/Exclusive</a>
      <a class ="collapse-item" href="createmap2.php">Create Map</a>
      <a class="collapse-item" href="manage_packages1.php">Manage Packages-kenya</a>
      <a class="collapse-item" href="manage_packages1tanzania.php">Manage Packages-tanzania</a>
    </div>
  </div>
</li> 

<li class="nav-item">
  <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#beachExtensionsSafaris" aria-expanded="true" aria-controls="beachExtensionsSafaris">
    <i class="fab fa-fw fa-wpforms"></i>
    <span>Long stay  safaris</span>
  </a>
  <div id="beachExtensionsSafaris" class="collapse" aria-labelledby="headingForm" data-parent="#accordionSidebar">
    <div class="bg-white py-2 collapse-inner rounded">
      <h6 class="collapse-header">Packages</h6>
      <a class="collapse-item" href="createprogram3.php">Create Program</a>
      <a class="collapse-item" href="createrates3.php">Create Rates</a>
      <a class="collapse-item" href="createinclusiveexclusive3.php">Create Inclusive/Exclusive</a>
      <a class="collapse-item" href="createmap3.php">Create Map</a>
      <a class="collapse-item" href="manage_packages2.php">Manage Packages-kenya</a>
      <a class="collapse-item" href="manage_packages2tanzania.php">Manage Packages-tanzania</a>
    </div>
  </div>
</li>

<li class="nav-item">
  <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#beachExtensionsSafaris1" aria-expanded="true" aria-controls="beachExtensionsSafaris">
    <i class="fab fa-fw fa-wpforms"></i>
    <span>Beach Extensions Safaris</span>
  </a>
  <div id="beachExtensionsSafaris1" class="collapse" aria-labelledby="headingForm" data-parent="#accordionSidebar">
    <div class="bg-white py-2 collapse-inner rounded">
      <h6 class="collapse-header">Packages</h6>
      <a class="collapse-item" href="createprogram4.php">Create Program</a>
      <a class="collapse-item" href="createrates4.php">Create Rates</a>
      <a class="collapse-item" href="createinclusiveexclusive4.php">Create Inclusive/Exclusive</a>
      <a class="collapse-item" href="createmap4.php">Create Map</a>
      <a class="collapse-item" href="manage_packages3.php">Manage Packages-kenya</a>
      <a class="collapse-item" href="manage_packages3tanzania.php">Manage Packages-tanzania</a>
    </div>
  </div>
</li>

<script>
  document.getElementById("toggleKenyaSafaris").addEventListener("click", function() {
    document.getElementById("shortStaySafaris").classList.add("show");
    document.getElementById("mediumStaySafaris").classList.add("show");
    document.getElementById("beachExtensionsSafaris").classList.add("show");
  });
</script>



<li class="nav-item">
  <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#shortStaySafari" aria-expanded="true" aria-controls="shortStaySafaris">
    <i class="fab fa-fw fa-wpforms"></i>
    <span>kenya-tanzania</span>
  </a>
  <div id="shortStaySafari" class="collapse" aria-labelledby="headingForm" data-parent="#accordionSidebar">
    <div class="bg-white py-2 collapse-inner rounded">
      <h6 class="collapse-header">Packages</h6>
      <a class="collapse-item" href="createprogram5.php">Create Program</a>
      <a class="collapse-item" href="createrates5.php">Create Rates</a>
      <a class="collapse-item" href="createinclusiveexclusive5.php">Create Inclusive/Exclusive</a>
      <a class="collapse-item" href="createmap5.php">Create Map</a>
      <a class="collapse-item" href="manage_packages4.php">Manage Packages</a>
    </div>
  </div>
</li>
  <li class="nav-item">
    <a class="nav-link" href="updatehotel.php">
      <i class="fas fa-fw fa-hotel"></i>
      <span>Update_hotel</span>
    </a>
  </li>

  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#packageForm" aria-expanded="true" aria-controls="collapseForm">
      <i class="fas fa-fw fa-chart-area"></i>
      <span>Bookings</span>
    </a>
    <div id="packageForm" class="collapse" aria-labelledby="headingForm" data-parent="#accordionSidebar">
      <div class="bg-white py-2 collapse-inner rounded">
        <h6 class="collapse-header">bookings</h6>
        <a class="collapse-item" href="manage_bookings.php">manage_bookings</a>
        <a class="collapse-item" href="manage_booking2.php">manage_bookings</a>
      </div>
    </div>
  </li>


  <li class="nav-item">
    <a class="nav-link" href="manage_users.php">
      <i class="fas fa-fw fa-user"></i>
      <span>Users</span>
    </a>
  </li>
   <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#users" aria-expanded="true" aria-controls="collapseTable">
      <i class="fas fa-fw fa-users"></i>
      <span>User Management</span>
    </a>
    <div id="users" class="collapse" aria-labelledby="headingTable" data-parent="#accordionSidebar">
      <div class="bg-white py-2 collapse-inner rounded">
        <h6 class="collapse-header">Users</h6>
        <a class="collapse-item" href="user_register.php">Register User</a>
        <a class="collapse-item" href="Permissions.php">User Permissions</a>
      </div>
    </div>
  </li>
</ul>