<?php
require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';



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
        <h1>Logout</h1>
        <p>Are you sure you want to logout?</p>
        <a href="##"><button>Yes</button></a>
        <!-- ACTION TO LOG OUT/CLEAR COOKIES -->
        <a href="modify.php"><button>No</button></a>

       
    </main>

</body>

</html>