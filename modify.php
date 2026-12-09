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

$allEvents = getAllEvents($db);

// Toggle to Demo no events
// $allEvents = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);

    if ($id != null) {
        deleteEvent($db, $id);

        // Refreshes page, so the list can update
        header('Location: modify.php');
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'includes/links.php' ?>

    <title>Modify</title>

</head>

<body>
    <?php include 'includes/navigation.php' ?>
    <main>
        <h1>Modify Events</h1>

        <?php if ($allEvents != null) { ?>
            <?php foreach ($allEvents as $event) {
                $uniEvent = strtotime($event->event_date);
            ?>
                <div class="bord eventbox">
                    <h2><?php echo htmlspecialchars($event->title) ?> </h2>
                    <p>
                        <b>Date:</b>
                        <?php echo htmlspecialchars(date('F j, Y - g:ia', $uniEvent)); ?>
                        <br>
                        <b>Location:</b>
                        <?php echo htmlspecialchars($event->location); ?>

                        <br>
                        <!-- <b>Description:</b> -->
                         <hr>
                        <?php echo htmlspecialchars($event->description); ?>
                        <hr>

                    </p>
                    <p class="text-secondary">

                    <div class="buttonsRight">
                        <form action="modify.php" method="POST">

                        <!-- Edit Event -->
                        <a href="edit.php?id=<?= htmlspecialchars((int)$event->id) ?>"><button class="inline me-3">Edit Event</button></a>

                        <!-- Delete Event -->
                        <input type="hidden" name="event_id" value="<?php echo ($event->id)  ?>">
                        <button type="submit"><b class="text-danger inline">Delete Event</b></button>
                    </form>
                    </div>
                    </p>

                </div>
            <?php } ?>
        <?php } else { ?>

            <p>There are currently no past of future events. <br>Click below to create a new Event.</p>

            <div class="sub-nav">
                <a href="add.php"><button>Add Event</button></a>
            </div>
        <?php } ?>


    </main>

</body>

</html>