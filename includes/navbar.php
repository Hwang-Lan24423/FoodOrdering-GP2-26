<nav class="navbar navbar-expand-md bg-dark navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index1.php">Food Ordering System</a>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="collapsibleNavbar">
      <ul class="navbar-nav ml-auto">
        <?php if(isset($_SESSION['id'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="profile.php">Profile <i class="fas fa-user"></i></a>
          </li>
          
          <?php if($_SESSION['role'] == 3): // Admin ?>
            <li class="nav-item">
              <a class="nav-link" href="admin_dashboard.php">Dashboard <i class="fas fa-tachometer-alt"></i></a>
            </li>
          <?php elseif($_SESSION['role'] == 2): // Staff ?>
            <li class="nav-item">
              <a class="nav-link" href="staff_view.php">Management <i class="fas fa-tasks"></i></a>
            </li>
          <?php else: // Customer ?>
            <li class="nav-item"><a class="nav-link" href="index2.php">Cakes <i class="fas fa-birthday-cake"></i></a></li>
            <li class="nav-item"><a class="nav-link" href="index1.php">Milk Tea <i class='fas fa-glass-cheers'></i></a></li>
            <li class="nav-item">
              <a class="nav-link" href="cart.php">Cart <i class="fas fa-shopping-cart"></i> <span id="cart-item" class="badge badge-danger"></span></a>
            </li>
            <li class="nav-item"><a class="nav-link" href="orderhistory.php">History <i class="fas fa-book"></i></a></li>
          <?php endif; ?>

          <li class="nav-item">
            <a href="login.php?logout=1" onclick="return confirm('Are you sure?');" class="nav-link">Logout <i class="fas fa-sign-out-alt"></i></a>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="signup.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
