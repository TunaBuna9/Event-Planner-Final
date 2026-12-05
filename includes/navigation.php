<?php
$signedIn = isset($_SESSION['id']);
?>

<nav class="navbar navbar-expand-lg ">
  <div class="container-fluid">
    <a class="navbar-brand" href="events.php">
      <img src="images/icon.png" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
      BRAND NAME
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse " id="navbarNav">
      <ul class="navbar-nav justify-content-between w-100 text-center">
        <li class="nav-item">
          <a class="nav-link" href="events.php">Upcoming Events</a>
        </li>

        <li class="nav-item">
          <!-- Modify for log out!! -->

          <?php if ($signedIn != '') { ?>

            <ul class="navbar-nav justify-content-end w-100 text-center reversed">

              <li class="nav-item">
                <a class="nav-link" href="logout.php">Thing1</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="logout.php">Thing2</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="logout.php">Log Out</a>
              </li>
            </ul>

          <?php } else { ?>
        <li class="nav-item">
          <a class="nav-link" href="login.php">Log In</a>
        </li>
      <?php } ?>
      </li>

      </ul>
    </div>
  </div>
</nav>