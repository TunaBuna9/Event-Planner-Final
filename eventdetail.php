<?php
require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/classes/Event.php';

$event = getEvent($db,2);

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
        <h1><?php echo htmlspecialchars($event['title']) ?></h1>
        <div>
            <p> 
                <ul>
                    <li>Date: <?php echo htmlspecialchars($event['event_date']) ?></li>
                    <li>Location: <?php echo htmlspecialchars($event['location']) ?></li>
                </ul>
                <?php echo htmlspecialchars($event['description']) ?>
            </p>
        </div>

        <!-- Sign up Form -->
        <div></div>
    </main>

    
</body>
</html>