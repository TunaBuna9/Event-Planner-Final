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


$errors = [];
date_default_timezone_get();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?? '';

    if ($id != '') {
        $event = getEvent($db, $id) ?? '';

        if ($event == '') {
            $id = '';
            $errors['id_error'] = "Sorry, no item with that id was found. <br> Please select an item from the list of active event pages.";
        }
    } else {
        $errors['id_error'] = "Sorry that's not a valid event id. <br> Please select an item from the list of active event pages.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['event_id'] ?? '');

    $event['title'] = trim($_POST['title'] ?? '');
    $event['event_date'] = trim($_POST['date'] ?? '');
    $event['location'] = trim($_POST['location'] ?? '');
    $event['description'] = trim($_POST['description'] ?? '');

    if ($event['title'] === '') {
        $errors['title'] = 'Please enter a title';
    }

    if ($event['event_date'] === '') {
        $errors['date'] = 'Please enter a date';
    }

    if ($event['location'] === '') {
        $errors['location'] = 'Please enter a location or address';
    }

    if ($event['description'] === '') {
        $errors['description'] = 'Please enter a description';
    }

    if (!$errors) {

        // Info above -> object -> update sql - > database
        // Note: Optional parameters (id) go last
        $updateEvent = new Event($event['title'],  $event['event_date'],  $event['location'],  $event['description'], $id);

        updateEvent($db, $updateEvent);

        header('Location: modify.php');
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php if ($id != '' && $event['title'] != '') { ?>
            Edit - <?php echo htmlspecialchars($event['title']) ?>

        <?php } elseif ($id != '' && $event['title'] == '') { ?>
            Edit Event

        <?php } else { ?>
            No Event Found

        <?php } ?>
    </title>
    <?php include 'includes/links.php' ?>

</head>

<body>
    <?php include 'includes/navigation.php' ?>
    <main>
        <?php if (isset($errors['id_error'])) { ?>
            <div class="bord eventbox text-center">
                <h2 class="mt-2"> No Results</h2>
                <p><?php echo $errors['id_error'] ?></p>
                <div class="text-center  signup">
                    <a href="modify.php">
                        <button>Back to list</button>
                    </a>
                </div>
            </div>

        <?php } else { ?>

            <h1><?php echo htmlspecialchars($event['title']); ?></h1>
            <div class="bord eventbox">
                <a href="modify.php"> <i class="fa-solid fa-arrow-left-long"></i> Back to Events List</a>
                <br>
                <h2 class="sublabel">Modify the feilds to update the information about the current event.</h2>
                <form action="" method="POST">
                    <!-- Hidden!!! -->
                    <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($id) ?> ">
                    <label for="title">Event Title:</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($event['title']) ?>" maxlength="255" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>">

                    <?php if (isset($errors['title'])): ?>
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['title']) ?></div>
                    <?php endif; ?>
                    <br>

                    <label for="date">Date:</label>
                    <input type="datetime-local" name="date" value="<?php echo htmlspecialchars($event['event_date']) ?>" class="form-control <?= isset($errors['date']) ? 'is-invalid' : '' ?>">

                    <?php if (isset($errors['date'])): ?>
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['date']) ?></div>
                    <?php endif; ?>

                    <br>
                    <label for="location">Location:</label>
                    <input type="text" name="location" value="<?php echo htmlspecialchars($event['location']) ?>" maxlength="255" class="form-control <?= isset($errors['location']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($errors['location'])): ?>
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['location']) ?></div>
                    <?php endif; ?>

                    <br>
                    <label for="description">Description:</label>
                    <textarea name="description" value="<?php echo htmlspecialchars($event['description']) ?>" class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>" rows="4"><?php echo htmlspecialchars($event['description']) ?></textarea>
                    <?php if (isset($errors['description'])): ?>
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['description']) ?></div>
                    <?php endif; ?>
                    <br>

                    <div class="text-center mb-3 signup">
                        <button type="submit">Update Event Info</button>

                    </div>

                </form>

            </div>
        <?php } ?>


    </main>
</body>

</html>