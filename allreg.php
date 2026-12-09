<?php
session_start();

$adminCheck = $_SESSION['admin'];
if ($adminCheck != true) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/classes/Event.php';
require __DIR__ . '/classes/User.php';

$allEvents = getAllEvents($db);
$message = "";

// Toggle for no events demo
// $allEvents = [];


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'includes/links.php' ?>

    <title>All Registered Users</title>

</head>

<body>
    <?php include 'includes/navigation.php' ?>
    <main>
        <h1>All Registered Users</h1>

        <!-- Only shows block if there is an event -->
        <?php if ($allEvents != null) { ?>

            <!-- Displays each event, but only if there are registrations, otherwise, it will not show the event title. Inlcudes past events for record keeping. -->
            <?php foreach ($allEvents as $event) {
                $user = getAllReg($db, $event->id);

                // Toggle for events, but no registrations demo
                // $user = null;
            ?>
                <?php if ($user != null) { ?>

                   <div class="bord">
                     <p> <b><?php echo htmlspecialchars($event->title) ?> </b>

                    <?php foreach ($user as $details) { ?>
                    <p class ="ms-3">
                        <?php echo htmlspecialchars($details->name) ?> 
                         - 
                        <?php echo htmlspecialchars($details->email) ?>
                    </p>

                <?php } ?>
                                   </div>

            <?php } ?>

        <?php } ?>

    <?php } ?>

    <?php if ($allEvents == null) { ?>
        <p>There are currently no events for users to sign up for.<br>Create a new event and check back here for registrations.</p>
        <div class="sub-nav">
            <a href="add.php"><button>Add Event</button></a>
        </div>
    <?php } ?>

     <?php if ($user == null) { ?>
        <p>You have events, but no one have registered for them yet.<br>Check back here for registrations later.</p>

    <?php } ?>


    </main>

</body>

</html>