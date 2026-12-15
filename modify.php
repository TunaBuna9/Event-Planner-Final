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
    <title>Modify Events</title>
</head>

<body>
    <?php include 'includes/navigation.php' ?>
    <main class="pb-4">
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
                        <!-- Description: -->
                        <hr>
                        <div class="px-3">
                            <?php echo htmlspecialchars($event->description); ?>
                        </div>
                    <hr>
                    </p>

                    <div class="buttonsRight">
                        <!-- Edit Event -->
                         <span class="signup"> 
                            <a href="edit.php?id=<?= htmlspecialchars((int)$event->id) ?>">
                            <button>Edit Event</button>
                        </a>

</span>
                       

                        <!-- Delete Event -->
                        <form action="modify.php" method="POST" class="ms-3 formMax">
                            <input type="hidden" name="event_id" value="<?php echo ($event->id) ?> ">
                            <span class="delBut">
                                <button type="submit"><b class="inline">Delete Event</b></button>
                            </span>
                        </form>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="bord eventbox text-center signup">
                <p>There are currently no past of future events. <br>Click below to create a new Event.</p>

                <a href="add.php"><button>Add Event</button></a>
            </div>

        <?php } ?>

    </main>

</body>

</html>