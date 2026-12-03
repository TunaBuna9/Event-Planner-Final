<?php
require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/classes/Event.php';
echo $_SERVER['REQUEST_METHOD'];

// Filtering user input from url, or button links form previous page
if ($_SERVER['REQUEST_METHOD'] === 'GET'){
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
}


// Make setup for invalid operation - troubleshooting

// Gets input and searches table
$event = getEvent($db, (int) $id);
$uniEvent = strtotime($event['event_date']);

// Input is valid, but doesn't correlate with the databse
if ($event === false) {
    echo "No results. ";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['title']) ?> - Details</title>
    <?php include 'includes/links.php' ?>

</head>

<body>
    <?php include 'includes/navigation.php' ?>

    <main>
        <!-- Only displays details if the event id exists -->
        <?php if ($event != false) { ?>
            <h1><?php echo htmlspecialchars($event['title']) ?></h1>
            <div>
                <p>
                <ul>
                    <li>Date: <?php echo htmlspecialchars(date('F j, Y - g:ia', $uniEvent)); ?></li>
                    <li>Location: <?php echo htmlspecialchars($event['location']) ?></li>
                </ul>
                <?php echo htmlspecialchars($event['description']) ?>
                </p>
            </div>


            <!-- Link to sign up + value sending -->
            <form action="register.php" method="get"> 
            <!-- TESTING - MAke hidden -->
                    <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($id) ?>">

                    <input type="submit" value="Sign Up for <?php echo htmlspecialchars($event['title']) ?>">
                </form>
        <?php } ?>

        
        </div>
    </main>


</body>

</html>