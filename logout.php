<?php
session_start();

require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';

// Ensures loggined in first
$adminCheck = $_SESSION['admin'] ?? null;
if ($adminCheck != true) {
    header('Location: login.php');
    exit;
}

// Only clears session when 'yes' is clicked
if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    $_SESSION['admin'] = null;

    if (ini_get('session.use_cookies')) {
        $cookie = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 3600, // One hour ago.
            'path' => $cookie['path'],
            'domain' => $cookie['domain'],
            'secure' => $cookie['secure'],
            'httponly' => $cookie['httponly'],
        ]);
    }

    session_destroy();
    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'includes/links.php' ?>

    <title>Modify Events</title>

</head>

<body>
    <?php include 'includes/navigation.php' ?>
    <main>
        
        <div class="bord vAdjust smallbox text-center signup">
            <h1 class="mb-1">Logout</h1>
            <h2 class="sublabel">Are you sure you want to logout?</h2>
            <form action="#" method="POST" class="ms-3 formMax">
                <input type="hidden" name="logout" value="true">
                <button type="submit">Yes</button>
            </form>
            <a href="modify.php"><button>No</button></a>

        </div>

    </main>
</body>

</html>