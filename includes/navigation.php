<nav class="navbar navbar-expand-lg ">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">
      <img src="images/fish_icon.png" alt="Logo" width="24" height="24" class="d-inline-block align-text-top">
      The Ocean Star
    </a>
    <button class="navbar-toggler navTog" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse " id="navbarNav">
      <ul class="navbar-nav justify-content-between w-100 text-center">

        <li class="nav-item">
          <ul class="navbar-nav justify-content-start w-100 text-center ">
            <li class="nav-item">
              <a class="nav-link" href="index.php">
                <div class="menu-link">Home</div>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="events.php">
                <div class="menu-link">Upcoming Events</div>
              </a>
            </li>
        </li>
      </ul>

      <li class="nav-item">
        <!-- If admin, show extra on the right side (Large screen) -->
        <?php if (isset($_SESSION['admin'])) { ?>

          <ul class="navbar-nav justify-content-end w-100 text-center reversed">

            <li class="nav-item">
              <a class="nav-link" href="modify.php">
                <div class="menu-link">All Events</div>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="add.php">
                <div class="menu-link">Add Events</div>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="allreg.php">
                <div class="menu-link">All Registrations</div>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="logout.php">
                <div class="menu-link">Log Out</div>
              </a>
            </li>
          </ul>

        <?php } else { ?>
      <li class="nav-item">
        <a class="nav-link" href="login.php">
          <div class="menu-link">Log In</div>
        </a>
      </li>
    <?php } ?>
    </li>

    </ul>
    </div>
  </div>
</nav>