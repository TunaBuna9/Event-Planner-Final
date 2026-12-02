<?php
require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/classes/Event.php';


// Filtering user input from url, or button links form previous page
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
} else {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
}

// Make setup for invalid operation - troubleshooting

// Gets input and searches table
$event = getEvent($db, $id);

// Input is valid, but doesn't correlate with the databse
if ($event === false) {
    echo "No results. ";
}

echo ("id: " . $id);

$uniEvent = strtotime($event['event_date']);

// __ REGISTRATION FORM CODE __
$reg_name = "";
$reg_email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $reg_name = trim(filter_input(INPUT_POST, 'name') ?? '');
    $reg_email = trim(filter_input(INPUT_POST, 'name', FILTER_VALIDATE_EMAIL) ?? '');

    echo $id . $reg_name . $reg_email;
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
        <?php } ?>

        <!-- Sig1n up Form -->
        <div>
            <?php if ($event != false) { ?>

                <form action="eventdetail.php" method="POST">
                    <h2>Register for <?php echo htmlspecialchars($event['title']) ?></h2>
                    <!-- MAKE FIRST HIDDEN -->
                     <!-- Send to SQL staement instead, so no one can edit the value under dev tools?? -->
                    <input type="text" name="event_id" value="<?php echo htmlspecialchars($id) ?>">

                    <label for="name">Full Name</label>
                    <input type="text" name="name" value= "<?php $reg_name ?>">

                    <label for="email">Email Address</label>
                    <input type="email" name="email" value= "<?php $reg_email ?>">

                    <input type="submit">
                </form>

            <?php } ?>

        </div>
    </main>


</body>

</html>