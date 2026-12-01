<?php
require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';

// Variable setup

    // Event Display Vars
    $eventList = getAllEvents($db);
    $futureEvents = false;
    $noEvenMess = "";

// Gets current day 
$uniCurDay = time();

//Empty array to check no event message $eventList = [];
foreach ($eventList as $event) {
    // Gets datetime from the database
    $eventDay = $event['event_date'];
    $uniEvent = strtotime($eventDay);

    // Compares unix of both current date and event date and only display curent and futture events
    if ($uniCurDay <= $uniEvent) {
        echo htmlspecialchars($event['title']);
        echo htmlspecialchars(date('F j, Y - g:ia', $uniEvent));
        echo htmlspecialchars($event['location']);

        $futureEvents = true;
    }
}

if ($futureEvents == false){
    $noEvenMess = ("There are no upcoming events at this time. Please check back in later for more exciting opportunities!");
    echo $noEvenMess;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

</body>

</html>