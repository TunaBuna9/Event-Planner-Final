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

// Default value so it doesn't trigger false with no events.
$user = true;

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
        <div class="bord eventbox ">

            <!-- Only shows block if there is an event -->
            <?php if ($allEvents != null) { ?>

                <!-- Displays each event, but only if there are registrations, otherwise, it will not show the event title. Inlcudes past events for record keeping. -->
                <?php foreach ($allEvents as $event) {
                    $user = getAllReg($db, $event->id);

                    // Toggle for events, but no registrations demo
                    // $user = null;
                ?>
                    <?php if ($user != null) { ?>


                        <!-- If here is and event and it has registered users, it will display both email and the name given as sign up -->
                        <b><?php echo htmlspecialchars($event->title) ?> </b>
                        <ul class="nameList ">

                            <?php foreach ($user as $details) { ?>
                                <li>
                                    <?php echo htmlspecialchars($details->name) ?>
                                    -
                                    <?php echo htmlspecialchars($details->email) ?>
                                </li>

                            <?php } ?>

                        </ul>
                        <br>

                    <?php } ?>
                <?php } ?>

            <?php } ?>

            <?php if ($allEvents == null) { ?>
                <div class="text-center">
                    <p>There are currently no events for users to sign up for.<br>Create a new event and check back here for registrations.</p>
                    <a href="add.php"><button>Add Event</button></a>

                </div>


            <?php } ?>

            <?php if ($user == null) { ?>
                <div class="text-center">
                    <p>You have events created, but no one has registered for them yet.<br>Check back here later to see any new registrations.</p>
                </div>



            <?php } ?>

        </div>
    </main>

</body>

</html>