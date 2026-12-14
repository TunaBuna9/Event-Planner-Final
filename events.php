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

    <title>The Ocean Star - Home</title>

</head>

<body>
    <?php include 'includes/navigation.php' ?>
    <main>


            <div class="container">
                <div class="row">

                    <?php foreach ($eventList as $event) { // Gets datetime from the database
                        $eventDay = $event->event_date;
                        $uniEvent = strtotime($eventDay);
                        // Compares unix of both current date and event date and only display curent and future events
                        if ($uniCurDay <= $uniEvent) {
                            $futureEvents = true; ?>
                            <div class="col-sm-12 col-md-6 p-2">
                                <div class="card h-100  m-2 bord " >
                                    <h3 class="text-center card-title"><?php echo htmlspecialchars($event->title); ?></h3>
                                    
                                    <div class="card-body p-2">
                                        <p class="card-text">
                                            <b>Date: </b><?php echo htmlspecialchars(date('F j, Y - g:ia', $uniEvent)); ?>
                                            <br>
                                            <b>Location:</b> <?php echo htmlspecialchars($event->location); ?>
                                        </p>
                                    </div>
                                    <div class="text-center">
                                        <a href="eventdetail.php?id=<?= (int) $event->id ?>" class="btn btn-primary w-50 ">See Details</a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
        </div>



        <!-- No upcoming events message -->
        <?php if ($futureEvents == false) { ?>
            <div class="bord eventbox">

                <p class="text-center">There are no upcoming events at this time. Please check back in later for more exciting opportunities!</p>
            </div>
        <?php } ?>

    </main>

</body>

</html>