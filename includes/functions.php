

<?php

// Reterives all events from the events database and puts it into an array
function getAllEvents(PDO $db):array{
    $sql = 'SELECT id, title, event_date, location, description FROM `events` WHERE 1';
    return $db->query($sql)->fetchAll();

}

?>