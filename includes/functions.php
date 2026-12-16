
<?php

// Reterives all events from the events database and puts it into an array 
// Also sorted by date, oldest, current, then furture
function getAllEvents(PDO $db)
{
    $sql = 'SELECT id, title, event_date, location, description FROM `events` WHERE 1 ORDER BY event_date ASC';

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

// When users signs up for an event
function eventRegister(PDO $db, int $event_id, string $reg_name, string $reg_email)
{
    $sql = 'INSERT INTO registrations (id, event_id, name, email, registered_at)
    VALUES (NULL, :event_id, :reg_name, :reg_email, current_timestamp);';

    $statement = $db->prepare($sql);
    $statement->execute([
        ':event_id' => $event_id,
        ':reg_name' => $reg_name,
        ':reg_email' => $reg_email,
    ]);
}

// Add new Event - Admin Side
function addEvent(PDO $db, Event $newEvent): void
{
    $sql = 'INSERT INTO events (title, event_date, location, description)
            VALUES (:title, :event_date, :location, :description)';
    $statement = $db->prepare($sql);
    $statement->execute([
        ':title' => $newEvent->title,
        ':event_date' => $newEvent->event_date,
        ':location' => $newEvent->location,
        ':description' => $newEvent->description

    ]);
}

// Update existing Event - Admin Side
function updateEvent(PDO $db, Event $newEvent): void
{
    $sql = 'UPDATE events 
    SET id = :id, title = :title, event_date = :event_date, location = :location, description = :description
    WHERE id = :id;';
    $statement = $db->prepare($sql);
    $statement->execute([
        ':id' => $newEvent->id,
        ':title' => $newEvent->title,
        ':event_date' => $newEvent->event_date,
        ':location' => $newEvent->location,
        ':description' => $newEvent->description

    ]);
}

// Delete Event - Admin Side
function deleteEvent(PDO $db, int $id)
{
    $sql = 'DELETE FROM events WHERE id = :id; ';
    $statement = $db->prepare($sql);
    $statement->execute([
        ':id' => $id
    ]);
}

// Lists Registered Users by Event ID
// function getAllReg(PDO $db, int $id){
//     $sql = 'SELECT events.id, registrations.name, registrations.email FROM events INNER JOIN registrations ON registrations.event_id =events.id WHERE events.id = :id; ';

//     $statement = $db->prepare($sql);
//     $statement->execute([
//         ':id' => $id
//     ]);

//     $row = $statement->fetch(PDO::FETCH_ASSOC);

//     return User::fromRow($row);

// }


// Take id and creates an array of 'User' objects.
// Sorted by alphebetic order when applicable
function getAllReg(PDO $db, int $id): array
{
    $sql = 'SELECT events.id, registrations.name, registrations.email FROM events INNER JOIN registrations ON registrations.event_id =events.id WHERE events.id = :id ORDER BY registrations.name ASC;';

    $list = [];
    $statement = $db->prepare($sql);
    $statement->execute([
        ':id' => $id
    ]);

    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $list[] = User::fromRow($row);
    }
    return $list;
}

// Checks for admin
function adminCheck(PDO $db, string $username, string $password)
{
    $sql = 'SELECT admins.id, admins.username, admins.password_hash FROM `admins` WHERE admins.username = :username; ';

    $statement = $db->prepare($sql);
    $statement->execute([':username' => $username]);
    return $statement->fetch();
}

?>