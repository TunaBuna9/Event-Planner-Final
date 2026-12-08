<?php
session_start();

$adminCheck = $_SESSION['admin'];
if ($adminCheck != true){
    header('Location: login.php');
    exit;
}

require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/classes/Event.php';

$allEvents = getAllEvents($db);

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

        <?php if ($allEvents != null) { ?>
            <?php foreach ($allEvents as $event) { ?>
                <div>
                    <p> <b><?php echo htmlspecialchars($event->title) ?> </b>

                        <!-- Function with get regitered users based on id -->
                        <p>People names</p>

                    </p>
                <?php } ?>

            <?php } ?>


    </main>

</body>

</html>