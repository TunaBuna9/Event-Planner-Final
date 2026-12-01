

<?php

// Reterives all events from the events database and puts it into an array
function getAllEvents(PDO $db)
{
    $sql = 'SELECT id, title, event_date, location, description FROM `events` WHERE 1';

    $statement = $db->query($sql);
    $recordSet = $statement->fetchAll(PDO::FETCH_ASSOC);

    $allEvents = [];
    foreach ($recordSet as $row) {
        $allEvents[] = Event::fromRow($row);
    }

    return $allEvents;
}


// Retreives single event detail based on user inputed id.
function getEvent(PDO $db, int $event_select)
{

    $sql = 'SELECT * FROM `events` WHERE id = :selected_id; ';
    $statement = $db->prepare($sql);
    $statement->execute([':selected_id' => $event_select]);
    return $singleEvent = $statement->fetch();
}

?>