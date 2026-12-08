<?php
session_start();
require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/classes/Event.php';

$allEvents = getAllEvents($db);

// Toggle to Demo no events
// $allEvents = null;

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
                <div>
                    <p> <b><?php echo htmlspecialchars($event->title) ?> </b>
                        <br>
                        Date:
                        <?php echo htmlspecialchars(date('F j, Y - g:ia', $uniEvent)); ?>
                        <br>
                        Location:
                        <?php echo htmlspecialchars($event->location); ?>

                        <br>
                        <?php echo htmlspecialchars($event->description); ?>

                    </p>
                    <!-- Flex box? -->
                    <p class="text-secondary">

                        <!-- Edit Event -->
                        <a href="edit.php?id=<?= htmlspecialchars((int)$event->id) ?>"><button>Edit Event</button></a>

                        <!-- Delete Event -->
                    <form action="" method="GET" class="inline">
                        <input type="hidden" name="event_id" value="<?php ($event->id) ?>">
                        <button><b class="text-danger">Delete Event</b></button>
                    </form>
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