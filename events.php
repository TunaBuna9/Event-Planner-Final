<?php
session_start();

require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/classes/Event.php';


// Variable setup

// Event Display Vars
// Array of Event objects
$eventList = getAllEvents($db);

$futureEvents = false;
$noEvenMess = "";

// Gets current day 
$uniCurDay = time();

//Empty array to check no event message 
// $eventList = [];



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'includes/links.php' ?>

    <title>Document</title>

</head>

<body>
    <?php include 'includes/navigation.php' ?>
    <main>


        <!-- Display event -->
        <?php foreach ($eventList as $event) { // Gets datetime from the database
            $eventDay = $event->event_date;
            $uniEvent = strtotime($eventDay);
            // Compares unix of both current date and event date and only display curent and futture events
            if ($uniCurDay <= $uniEvent) {
                $futureEvents = true; ?>

                <div class="card" style="width: 75%;">
                    <img src="..." class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($event->title); ?></h5>
                        <p class="card-text">
                            Date: <?php echo htmlspecialchars(date('F j, Y - g:ia', $uniEvent)); ?>
                            <br>
                            Location: <?php echo htmlspecialchars($event->location); ?>
                        </p>

                        <a href="eventdetail.php?id=<?= (int) $event->id ?>" class="btn btn-primary">See Details</a>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>

        <!-- No upcoming events message -->
        <?php if ($futureEvents == false) { ?>
            <p>There are no upcoming events at this time. Please check back in later for more exciting opportunities!</p>
        <?php } ?>



    </main>

</body>

</html>