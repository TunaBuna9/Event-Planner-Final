<?php
session_start();

require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/classes/Event.php';

$id_error_check = "";

// Filtering user input from url, or button links form previous page
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $id_error_check = trim(filter_input(INPUT_GET, 'id'));
}

// Gets input and searches table
$event = getEvent($db, (int) $id);

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $event != false) {
    $uniEvent = strtotime($event['event_date']);
} else {
    $uniEvent = "";
}


// Input is valid, but doesn't correlate with the databse
// Checks id to give error details
// Error variable setup
$idError = '';

if ($event === false) {
    if ($id_error_check === "") {
        // Id was left blank, but not because of the int filter
        $idError = "Please enter an event id or select an event from the upcoming events list!";
    } elseif ($id === false) {
        // Id included more than just numbers
        $idError = "To search for an event, please only use numbers, or select an event from the upcoming events list!";
    } elseif ($event === false) {
        // Id only contains valid values, but is not within the database
        $idError = "Sorry, there is no current event with that id, please try again or select an event from the upcoming events list!";
    } else {
        // Unforseen errors covered
        $idError = "Sorry, that event couldn't be found, please try again or select an event from the upcoming events list!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php if ($event != false) { ?>
            <?php echo htmlspecialchars($event['title']) ?> - Details
        <?php } else { ?>
            Event Not Found
        <?php } ?>
    </title>
    <?php include 'includes/links.php' ?>
</head>

<body>
    <?php include 'includes/navigation.php' ?>

    <main>

        <!-- Only displays details if the event id exists -->
        <?php if ($event != false) { ?>
            <div class="bord smallbox">

                <a href="events.php"> <i class="fa-solid fa-arrow-left-long"></i> Back to Events List</a>
                <br>
                <h1><?php echo htmlspecialchars($event['title']) ?></h1>
                <div>
                    <p>
                    <ul>
                        <li>Date: <?php echo htmlspecialchars(date('F j, Y - g:ia', $uniEvent)); ?></li>
                        <li>Location: <?php echo htmlspecialchars($event['location']) ?></li>
                    </ul>
                    <hr>
                    <?php echo htmlspecialchars($event['description']) ?>
                    <hr>
                    </p>
                </div>


                <!-- Link to sign up + value sending -->
                <form action="register.php" method="get">
                    <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($id) ?>">

                    <div class="text-center signup">
                        <button type="submit ">Sign Up for <?php echo htmlspecialchars($event['title']) ?></button>
                    </div>
                </form>
            </div>
        <?php } ?>

        <!-- Error displays -->
        <?php if ($event === false) { ?>
            <div class="bord smallbox text-center vAdjust signup">
                <h2 class="sublabel">No event found</h2> 
                <p><?php echo htmlspecialchars($idError) ?></p>
                
                <a href="events.php"><button>Back to Events</button></a>
            </div>
        <?php } ?>

    </main>

</body>

</html>