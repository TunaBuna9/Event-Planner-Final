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

// Variable seyup 
$title = '';
$date = '';
$loca = '';
$desc = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $loca = trim($_POST['location'] ?? '');
    $desc = trim($_POST['description'] ?? '');

    if ($title === '') {
        $errors['title'] = 'Please enter a title';
    }

    if ($date === '') {
        $errors['date'] = 'Please enter a date';
    }

    if ($loca === '') {
        $errors['location'] = 'Please enter a location or address';
    }

    if ($desc === '') {
        $errors['description'] = 'Please enter a description';
    }

    if (!$errors) {

        // Combines all filtered info and adds it to an object thats then fed to the function below to add the info to the databse
        $newEvent = new Event($title,  $date,  $loca,  $desc, null);
        addEvent($db, $newEvent);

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
    <title>Create New Event</title>
    <?php include 'includes/links.php' ?>

</head>

<body>
    <?php include 'includes/navigation.php' ?>
    <main>

        <h1>Create a New Event</h1>
        <div class="bord eventbox">
            <h2 class="sublabel">Fill out the form to add a new event</h2>
            <form action="#" method="POST">
                <label for="title">Event Title:</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($title) ?>" maxlength="255" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>">

                <?php if (isset($errors['title'])): ?>
                    <div class="invalid-feedback"><?php echo htmlspecialchars($errors['title']) ?></div>
                <?php endif; ?>
                <br>

                <label for="date">Date:</label>
                <input type="datetime-local" name="date" value="<?php echo htmlspecialchars($date) ?>" class="form-control <?= isset($errors['date']) ? 'is-invalid' : '' ?>">

                <?php if (isset($errors['date'])): ?>
                    <div class="invalid-feedback"><?php echo htmlspecialchars($errors['date']) ?></div>
                <?php endif; ?>

                <br>
                <label for="location">Location:</label>
                <input type="text" name="location" value="<?php echo htmlspecialchars($loca) ?>" maxlength="255" class="form-control <?= isset($errors['location']) ? 'is-invalid' : '' ?>">
                <?php if (isset($errors['location'])): ?>
                    <div class="invalid-feedback"><?php echo htmlspecialchars($errors['location']) ?></div>
                <?php endif; ?>

                <br>

                <label for="description">Description:</label>
                <textarea name="description" value="<?php echo htmlspecialchars($desc) ?>" class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>" rows= "4"><?php echo htmlspecialchars($desc) ?> </textarea>
                <?php if (isset($errors['description'])): ?>
                    <div class="invalid-feedback"><?php echo htmlspecialchars($errors['description']) ?></div>
                <?php endif; ?>
                <br>

                <div class="text-center mb-3 signup">
                    <button type="submit">Create Event</button>
                </div>

            </form>

        </div>
    </main>


</body>

</html>