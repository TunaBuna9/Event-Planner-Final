<?php

require __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/classes/Event.php';

echo "type: " . $_SERVER['REQUEST_METHOD'];

// __ REGISTRATION FORM CODE __
$reg_name = "";
$reg_email = "";
$event = "";

// Error handling from id get 
$urlerrors = [];
$urlerrors['invalid_id'] = "";
$urlerrors['id_nomatch'] = "";
$urlerrors['date'] = "";

// User input error handling
$errors = [];

// Page display toggle
$succsess = false;


if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = filter_input(INPUT_GET, 'event_id', FILTER_VALIDATE_INT) ?? false;

    if ($id === false) {
        $event = false;
        $urlerrors['invalid_id'] = "Sorry, that's not a valid item. Please try again, or check out upcoming events page for more exciting events!";
    } else {
        $event = getEvent($db, (int) $id);

        if ($event == null) {
            $event === false;
            $urlerrors['id_nomatch'] = "Sorry, there's no item matching that id. Please try again, or check out upcoming events page for more exciting events!";
        } else {
            // Date Check
            $uniCurDay = time();
            if ($uniCurDay >= strtotime($event['event_date'])) {
                $event = false;
                $urlerrors['date'] = "Sorry, this event is already over.";
            }
        }
    }
}

// Data to send to sql staements
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
    $reg_name = trim(filter_input(INPUT_POST, 'name') ?? '');
    $reg_email = trim(filter_input(INPUT_POST, 'email') ?? '');

    $event = getEvent($db, (int) $id);

    if (!$reg_name) {
        $errors['name'] = 'Please enter your first and last name.';
    };

    if (!$reg_email) {
        $errors['email'] = 'Please enter your email address.';
    } else {
        $checkEmail = trim(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL) ?? '');
        if ($checkEmail === '') {
            $errors['email'] = 'That adress does not exist. Please enter a valid email address';
        }
    };

    // TESTING
    if (!$errors) {
        echo "Ready for sql";

        // SQL STATEMENTS!!!! 

        // CHECK FOR 
        $succsess = true;
    }
}


// TESTING
echo "<br>";
echo "ID: " . $id;
echo "<br>";
echo "NAme: " . $reg_name;
echo "<br>";
echo "email: " . $reg_email;

// ERROR HANDELING + ONLY ALLOW FUTRE EVENTSs



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include 'includes/links.php' ?>

</head>

<body>
    <?php include 'includes/navigation.php' ?>

    <main>
        <!-- Sign up Form -->
        <div>
            <?php if ($event != false && $succsess != true) { ?>

                <form action="register.php" method="POST" novalidate>
                    <h2>Register for <?php echo htmlspecialchars($event['title']) ?></h2>

                    <!-- MAKE FIRST HIDDEN -->
                    <!-- Event ID -->
                    <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($id) ?>">

                    <!-- Users Sign up name -->
                    <label class="formLabel" for="name"> First and Last Name: </label>
                    <input
                        class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                        type="text"
                        id="name"
                        name="name"
                        value="<?= htmlspecialchars($reg_name); ?>">

                    <?php if (isset($errors['name'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['name']) ?></div>
                    <?php endif; ?>

                    <!-- User sign up email -->
                    <label class="formLabel" for="email"> Email Address: </label>
                    <input
                        class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                        type="text"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($reg_email); ?>">

                    <?php if (isset($errors['email'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['email']) ?></div>
                    <?php endif; ?>

                    <input type="submit" value="Sign up for <?php echo htmlspecialchars($event['title']) ?>">
                </form>

            <?php } ?>

            <!-- Major erros and alt display -->
            <?php if ($event === false) { ?>
                <div>
                    <?php echo htmlspecialchars($urlerrors['date']) ?>
                    <?php echo htmlspecialchars($urlerrors['invalid_id']) ?>
                    <?php echo htmlspecialchars($urlerrors['id_nomatch']) ?>
                    <a href="events.php"><button>Back to Events</button></a>

                </div>
            <?php } ?>


            <?php if ($succsess == true) { ?>
                <p>DISPLAY RESULTS HERE</p>
            <?php } ?>


    </main>
</body>

</html>