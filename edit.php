<?php
require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/classes/Event.php';


$errors = [];
$errors['id_error'] = '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?? '';

    if ($id != '') {
        $event = getEvent($db, $id) ?? '';

        if ($event == '') {
            $id = '';
            $errors['id_error'] = "Sorry, no item with that id was found.";
        } else {
            echo $id;
            echo $event['title'];
        }
    } else {
        $errors['id_error'] = "Sorry that's not a valid event id.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php if ($id != '') { ?>
            Edit - <?php echo htmlspecialchars($event['title']) ?>

        <?php } else { ?>
            No Event Found

        <?php } ?>
    </title>
    <?php include 'includes/links.php' ?>

</head>

<body>

    <?php if ($errors['id_error'] != '') { ?>
        <p><?php echo $errors['id_error'] ?></p>

    <?php } ?>

</body>

</html>